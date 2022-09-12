<div>
    <div></div>
    <div></div>
    <div>Reservation E-Ticket</div>
    <div>
        This email is sent to you because your reservation #{{ $customerBook->code }} has been scheduled.
    </div>
    <div>
        This E-Ticket shows your reservation information
    </div>
    <div>
        Reservation #{{ $customerBook->code }}
    </div>
    <div>
        Seat #
    </div>
    <div>
        Bus #
    </div>
    <div>Passenger info</div>
    <div>Customer's name: {{ $customerBook->customer->name }}</div>
    <div>Phone: {{ $customerBook->customer->phone }}</div>
    <div>Your comments: {{ $customerBook->note }}</div>
    <div>Trip details</div>
    <div>Date: {{ $customerBook->date_to_start }}</div>
    <div>Departure time: {{ $customerBook->time_to_start }}</div>
    <div>Departure location: </div>
    <div>Drop off location: </div>
</div>
