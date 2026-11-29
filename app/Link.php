<?php

namespace App;

use Eloquent;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Link
 * @package App
 * @mixin Eloquent
 */
class Link extends Model
{
    protected $fillable = ['linkName', 'link', 'address', 'zipCode', 'city', 'phone'];

    /**
     * Adresse complète sur une ligne (vide si aucune information).
     */
    public function fullAddress(): string
    {
        $cityLine = trim($this->zipCode . ' ' . $this->city);

        return collect([$this->address, $cityLine])->filter()->implode(', ');
    }

    /**
     * Téléphone affiché de façon homogène : "03 80 29 30 31".
     * Les numéros courts (3646...) ou atypiques sont laissés tels quels.
     */
    public function formattedPhone(): ?string
    {
        if (!$this->phone) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->phone);

        return strlen($digits) === 10
            ? trim(chunk_split($digits, 2, ' '))
            : trim($this->phone);
    }

    /**
     * Valeur pour un lien "tel:" (chiffres uniquement).
     */
    public function phoneHref(): ?string
    {
        return $this->phone ? 'tel:' . preg_replace('/[^\d+]/', '', $this->phone) : null;
    }
}
