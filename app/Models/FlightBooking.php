<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightBooking extends Model
{
    use HasFactory;
    protected $table = 'flight_bookings';

    public function bookingInvoices()
    {
        return $this->hasOne(BookingInvoice::class, 'booking_id');
    }

    

    public function getPaymentHistory(){
        return $this->hasMany(BookingPaymentHistory::class, 'booking_id');
    }

    public function supplier_invoice()
    {
        return $this->hasOne(supplier_invoice::class, 'booking_id');
    }

    public function getSuppliersPaymentHistory(){
        return $this->hasMany(SuppliersPaymentHistory::class, 'booking_id');
    }
}
