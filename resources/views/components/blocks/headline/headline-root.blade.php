<div
	{{ $attributes->twMerge('flex flex-col gap-2')->merge([
	    'data-slot' => 'headline-root',
	]) }}
>
	<x-narsil::ui.heading.heading-root
		:level="$level"
		:variant="$variant"
	>
		{{ $slot }}
	</x-narsil::ui.heading.heading-root>
	@if (filled($subtitle))
		<p
			class="text-foreground"
		>
			{{ $subtitle }}
		</p>
	@endif
</div>
