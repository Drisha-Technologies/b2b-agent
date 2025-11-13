@foreach ($bookings ?? '' as $index => $b)
    @php
        $bookingDetails = json_decode($b->booking_details, true);
        $prettyBookingDetails = json_encode($bookingDetails, JSON_PRETTY_PRINT);
        // dd($prettyBookingDetails);
    @endphp
    {{-- @if ($b->mode == 'self') --}}
    @if (!$b->passengers->isEmpty() && $b->contact)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $b->passengers->first()->first_name }}</td>
            <td>{{ $b->passengers->first()->last_name }}</td>
            <td>{{ $b->contact->email }}</td>
            <td>{{ $b->contact->phone_number }}</td>
            <td>{{ $bookingDetails['TripId'] }}</td>
            <td>{{ $bookingDetails['ProductId'] }}</td>
            <td>{{ $bookingDetails['Pnr'] }}</td>
            <td class="text-start">
                <a href="/booking-user/{{ $b->id }}" class="btn btn-sm btn-success me-2">
                    <i class="ri-eye-2-fill me-1"></i>
                </a>
                <a href="/retrieve-ref/{{ $b->id }}" class="btn btn-sm btn-warning me-2">
                    <i class="fe-edit fe me-1"></i>
                </a>
            </td>
        </tr>
    @else
        <tr>
            {{-- <div class="d-none" id="paxInfo_{{ $index }}">
    {{ json_encode($paxInfo) }}</div> --}}
            {{-- <div class="d-none" id="bookingDetails_{{ $index }}">
    {{ json_encode($bookingDetails) }}</div> --}}
            <td>{{ $index + 1 }}</td>
            <td>{{ $bookingDetails['Travellers'][0]['firstName'] }}</td>
            <td>{{ $bookingDetails['Travellers'][0]['lastName'] }}</td>
            <td></td>
            <td></td>
            <td>{{ $bookingDetails['TripId'] }}</td>
            <td>{{ $bookingDetails['ProductId'] }}</td>
            <td>{{ $bookingDetails['Pnr'] }}</td>
            <td class="text-start">
                <a href="/booking-user/{{ $b->id }}" class="btn btn-sm btn-success me-2">
                    <i class="ri-eye-2-fill me-1"></i>
                </a>
                <a href="/retrieve-ref/{{ $b->id }}" class="btn btn-sm btn-warning me-2">
                    <i class="fe-edit fe me-1"></i>
                </a>
            </td>
        </tr>
    @endif
@endforeach
