@php
	$containerPadding = match (true) {
	    $paddingTop === 'lg' || $paddingBottom === 'lg'
	        => 'pt-16 pb-16 md:pt-24 md:pb-24 lg:pt-32 lg:pb-32 xl:pt-40 xl:pb-40',
	    $paddingTop === 'md' || $paddingBottom === 'md'
	        => 'pt-8 pb-8 md:pt-12 md:pb-12 lg:pt-16 lg:pb-16 xl:pt-20 xl:pb-20',
	    $paddingTop === 'sm' || $paddingBottom === 'sm' => 'pt-4 pb-4 md:pt-6 md:pb-6 lg:pt-8 lg:pb-8 xl:pt-10 xl:pb-10',
	    default => '',
	};
@endphp

<x-narsil::ui.container.container-root
	{{ $attributes->twMerge($containerPadding)->merge([
	        'data-slot' => 'text-root',
	    ])->merge([
	        'data-narsil-node' => $nodeId,
	    ]) }}
>
	<div
		class="mx-auto w-full max-w-3xl"
	>
		<x-blocks.headline.headline-root
			:level="$contentData['heading']['level']"
			:subtitle="$contentData['heading']['subtitle'] ?? null"
			:variant="$contentData['heading']['style']"
		>
			{{ $contentData['heading']['title'] ?? '' }}
		</x-blocks.headline.headline-root>
		<x-narsil::ui.rich-text.rich-text-root
			:html="$contentData['text'] ?? ''"
			class="mt-4"
		/>
	</div>
</x-narsil::ui.container.container-root>
