<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    private const VAT_PERCENTAGE = 20;

    protected $fillable = [
        'key',
        'status',
        'paid_at',
        'price',
        'payment_text',
        'payment_method_id',
        'payment_method_type',
        'sent_confirmation_email',
        'sent_invoice_email',
        'reminder_sent_at',
    ];

    protected $appends = ['price_vat', 'price_rsd_vat'];

    // Veza sa RegistrationSectionFieldValue tabelom
    public function fields()
    {
        return $this->hasMany(RegistrationSectionFieldValue::class, 'registration_id');
    }

    /**
     * Return all dynamic attributes
     */
    public function getDynamicAttributes()
    {
        $attributes = [];

        // Loop through the related records to add all dynamic attributes
        foreach ($this->fields as $fieldValue) {
            $attributes[$fieldValue->name] = $fieldValue->value;
        }

        return $attributes;
    }

    /**
     * Append dynamic attributes to the model's array form
     *
     * @return array
     */
    public function toArray()
    {
        $array = parent::toArray();

        // Merge dynamic attributes with the standard attributes
        $dynamicAttributes = $this->getDynamicAttributes();
        return array_merge($array, $dynamicAttributes);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function getPriceRsdAttribute()
    {
        return $this->price * get_option('eur_exchange');
    }

    public function getPriceVatAttribute()
    {
        $totalPrice = $this->price;
        $basePrice = round($totalPrice / (1 + self::VAT_PERCENTAGE / 100), 2);
        $vatAmount = round($totalPrice - $basePrice, 2);

        return number_format($basePrice, 2, '.', ',') . ' € + VAT ' .
            number_format($vatAmount, 2, '.', ',') . ' € = ' .
            number_format($totalPrice, 2, '.', ',') . ' €';
    }

    public function getPriceRsdVatAttribute()
    {
        $totalPrice = $this->price_rsd;
        $basePrice = round($totalPrice / (1 + self::VAT_PERCENTAGE / 100), 2);
        $vatAmount = round($totalPrice - $basePrice, 2);

        return number_format($basePrice, 2, '.', ',') . ' ' . get_option('price_rsd_sign') . ' + VAT ' .
            number_format($vatAmount, 2, '.', ',') . ' ' . get_option('price_rsd_sign') . ' = ' .
            number_format($totalPrice, 2, '.', ',') . ' ' . get_option('price_rsd_sign') . '';
    }

    // Pretpostavimo da 'price' predstavlja cenu sa decimale
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, '.', ',') . ' ' . get_option('price_eur_sign');
    }

    public function getFormattedPriceRsdAttribute()
    {
        return number_format($this->price * get_option('eur_exchange'), 2, '.', ',') . ' ' . get_option('price_rsd_sign');
    }

    public function getPaidAtFormattedAttribute()
    {
        return Carbon::parse($this->paid_at)->format('d/m/Y');
    }
}
