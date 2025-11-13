<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    ////new

   //  protected $table = 'bookings';

    public function flightBookingDetails()
    {
        return $this->hasOne(FlightBooking::class, 'booking_id');
    }

    public function hotelBookingDetails()
    {
        return $this->hasOne(HotelBookingDetails::class, 'booking_id');
    }

    public function transportBookingDetails()
    {
        return $this->hasOne(TransportBookingDetails::class, 'booking_id');
    }

    public function umrahBookingDetails()
    {
        return $this->hasOne(UmrahBookingDetails::class, 'booking_id');
    }

     public function getBookingInvoce()
    {
        return $this->hasOne(BookingInvoice::class, 'booking_id');
    }


    ///end
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }
    public function contact()
    {
        return $this->hasOne(PassengerContact::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function booking_invoice()
    {
        return $this->hasOne(Invoice::class, 'booking_id', 'id');
    }



    

    public function booking_unpiadinvoice()
    {
        return $this->hasOne(Invoice::class, 'booking_id', 'id')->whereColumn('already_paid', '<', 'balance');
    }

    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
