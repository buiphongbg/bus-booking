<div style="max-width: 550px; margin: 0 auto;">
    <div><h1>ABC Company</h1></div>
    <div style="font-size: 15px">
        {{ $customerBook->route->from_location->name }} Tel: {{ $customerBook->route->from_location->contact_phones }} |
        {{ $customerBook->route->to_location->name }} Tel: {{ $customerBook->route->to_location->contact_phones }} |
    </div>
    <div><h1 style="text-align: center;">Reservation E-Ticket</h1></div>
    <p>
        This email is sent to you because your reservation <strong>#{{ $customerBook->code }}</strong> has been scheduled.
    </p>
    <p>
        This E-Ticket shows your reservation information
    </p>
    <div>
        <span style="width: 90px; display: inline-block;">Reservation #</span> {{ $customerBook->code }}
    </div>
    <div>
        <span style="width: 90px; display: inline-block;">Seat #</span>
        {{ !empty($customerBook->order_details) ? implode(', ', $customerBook->order_details->pluck('seat_id')->toArray()) : '' }}
    </div>
    <div>
        <span style="width: 90px; display: inline-block;">Bus #</span>
        {{ !empty($customerBook->order_details) ? implode(', ', $customerBook->order_details->pluck('bus_order.bus_index')->toArray()) : '' }}
    </div>
    <br>
    <div style="text-transform: uppercase; font-weight: bold;">Passenger info</div>
    <div>
        <span style="width: 120px; display: inline-block;">Customer's name:</span>{{ $customerBook->customer->name }}
    </div>
    <div>
        <span style="width: 120px; display: inline-block;">Phone:</span>{{ $customerBook->customer->phone }}
    </div>
    <div>
        <span style="width: 120px; display: inline-block;">Your comments:</span>{{ $customerBook->note }}
    </div>
    <br>
    <div style="text-transform: uppercase; font-weight: bold;">Trip details</div>
    <div>
        <span style="width: 140px; display: inline-block;">Date:</span>
        {{ \Carbon\Carbon::parse($customerBook->date_to_start)->format('l M d Y') }}
    </div>
    <div>
        <span style="width: 140px; display: inline-block;">Departure time:</span>{{ $customerBook->time_to_start }}
    </div>
    <div>
        <span style="width: 140px; display: inline-block;">Departure location:</span>{{ $customerBook->route->from_location->name }}
    </div>
    <div>
        <span style="width: 140px; display: inline-block;">Drop off location:</span>{{ $customerBook->route->to_location->name }}
    </div>
</div>
