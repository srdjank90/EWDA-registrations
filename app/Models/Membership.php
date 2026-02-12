<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = [
        'key',
        'first_name',
        'last_name',
        'institution',
        'pib',
        'register_number',
        'address',
        'city',
        'postal_code',
        'country',
        'phone',
        'email',
        'payment_method',
        'price',
        'status',
        'paid_at'
    ];

    protected $appends = ['formatted_price', 'formatted_price_rsd', 'price_rsd'];

    // Pretpostavimo da 'price' predstavlja cenu sa decimale
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, '.', ',') . ' ' . get_option('price_eur_sign');
    }

    public function getFormattedPriceRsdAttribute()
    {
        return number_format($this->price * get_option('eur_exchange'), 2, '.', ',') . ' ' . get_option('price_rsd_sign');
    }

    public function getPriceRsdAttribute()
    {
        return number_format($this->price * get_option('eur_exchange', 120), 2, '.', ',') . ' ' . get_option('price_rsd_sign');
    }

    public function getPaidAtFormattedAttribute()
    {
        return Carbon::parse($this->paid_at)->format('d/m/Y');
    }
}
