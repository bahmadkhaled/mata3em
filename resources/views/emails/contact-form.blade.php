<x-mail::message>
# New contact message

**Name:** {{ $data['name'] ?? '' }}

**Email:** {{ $data['email'] ?? '' }}

**Restaurant:** {{ $data['restaurant_name'] ?? '—' }}

**Message:**

{{ $data['message'] ?? '' }}
</x-mail::message>

