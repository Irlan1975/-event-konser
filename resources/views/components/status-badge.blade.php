@props(['order'])

<span class="badge {{ $order->statusClasses() }}">{{ $order->statusLabel() }}</span>
