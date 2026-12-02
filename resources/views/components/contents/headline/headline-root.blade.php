@php

	#region USE

	use Illuminate\Support\Arr;

	#endregion

@endphp

@php
	$paddingClasses = [
	    'bottom' => match ($paddingBottom) {
	        'lg' => 'pb-16 md:pb-24 lg:pb-32 xl:pb-40',
	        'md' => 'pb-8 md:pb-12 lg:pb-16 xl:pb-20',
	        'sm' => 'pb-4 md:pb-6 lg:pb-8 xl:pb-10',
	        default => '',
	    },
	    'top' => match ($paddingTop) {
	        'lg' => 'pt-16 md:pt-24 lg:pt-32 xl:pt-40',
	        'md' => 'pt-8 md:pt-12 lg:pt-16 xl:pt-20',
	        'sm' => 'pt-4 md:pt-6 lg:pt-8 xl:pt-10',
	        default => '',
	    },
	];
@endphp

<x-narsil::ui.container.container-root
	{{ $attributes->twMerge(Arr::join($paddingClasses, ' '))->merge([
	    'data-narsil-node' => $nodeId,
	    'data-slot' => 'headline-root',
	]) }}
>
	<div
		class="mx-auto w-full max-w-3xl"
	>
		<x-blocks.headline.headline-root
			:level="$contentData['level']"
			:subtitle="$contentData['subtitle'] ?? null"
			:variant="$contentData['style']"
		>
			{{ $contentData['title'] ?? '' }}
		</x-blocks.headline.headline-root>
	</div>
</x-narsil::ui.container.container-root>
