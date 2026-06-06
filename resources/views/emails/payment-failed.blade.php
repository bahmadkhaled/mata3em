@include('emails.layout', ['slot' => view('emails.partials.payment-failed-body', get_defined_vars())->render()])

