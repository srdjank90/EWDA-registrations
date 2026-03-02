<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('registration_sections')->where('id', 10)->update([
            'name' => 'Payment Option / Način plaćanja',
            'position' => 6,
            'updated_at' => $now,
        ]);

        DB::table('registration_sections')->where('id', 11)->update([
            'name' => 'Sponsor Information / Informacije sponzora',
            'position' => 7,
            'updated_at' => $now,
        ]);

        DB::table('registration_sections')->where('id', 12)->update([
            'name' => 'Payment Methods / Način plaćanja',
            'position' => 8,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 33)->update([
            'label' => 'Payment Type/Vrsta plaćanja',
            'options' => 'Personally/Lično:Registration fee will pay personally, as an individual. / Kotizaciju plaćam lično, kao fizičko lice|My Company/Moja kompanija:Registration fee for me will pay my company (institution) / Kotizaciju za mene plaća moja kompanija (institucija)|Sponsor/Sponzor:Registration fee for me will pay sponsor / Kotizaciju za mene platiće sponzor',
            'class' => 'col-md-12',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 34)->update([
            'label' => 'Organization, Institution, Sponsor / Organizacija, institucija, sponzor',
            'class' => 'col-md-9',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 35)->update([
            'label' => 'Vat No/PIB',
            'class' => 'col-md-3',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 36)->update([
            'label' => 'Address/Adresa',
            'class' => 'col-md-5',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 37)->update([
            'label' => 'City/Grad',
            'class' => 'col-md-5',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 38)->update([
            'label' => 'Postal Code/Poštanski broj',
            'class' => 'col-md-2',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 39)->update([
            'label' => 'Country/Država',
            'class' => 'col-md-4',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 40)->update([
            'label' => 'Phone/Telefon',
            'class' => 'col-md-4',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 41)->update([
            'label' => 'Email Address / Email adresa * Sponsor / Sponzor - Contact / Kontakt',
            'class' => 'col-md-4',
            'required' => 1,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 42)->update([
            'label' => 'Payment Intro Text',
            'class' => 'col-md-12',
            'required' => 0,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);

        DB::table('registration_section_fields')->where('id', 43)->update([
            'label' => 'Payment Method',
            'class' => 'col-md-12',
            'required' => 0,
            'active' => 0,
            'display_registration_view' => 1,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        // no-op
    }
};
