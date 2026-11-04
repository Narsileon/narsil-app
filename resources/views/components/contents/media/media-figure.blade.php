@if ($media)
	<figure
		{{ $attributes->twMerge()->merge([
		    'data-slot' => 'media-figure',
		]) }}
	>
		@if ($media['type'] === 'video')
			<video
				class="aspect-3/2 w-full rounded-lg object-cover"
				controls
				playsinline
			>
				<source
					@if ($media['mime_type']) type="{{ $media['mime_type'] }}" @endif
					src="{{ $media['url'] }}"
				>
			</video>
		@else
			<img
				{{ $imageAttributes }}
				class="h-auto w-full rounded-lg"
			>
		@endif
		@if ($media['caption'] !== '')
			<figcaption
				class="mt-2 text-center text-sm"
			>
				{{ $media['caption'] }}
			</figcaption>
		@endif
	</figure>
@endif
