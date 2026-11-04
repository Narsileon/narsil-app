<x-narsil::ui.container.container-root
	{{ $attributes->twMerge('py-4 md:py-6 lg:py-8 xl:py-10')->merge([
	    'data-slot' => 'media-root',
	    'data-narsil-node' => $nodeId,
	]) }}
>
	<div
		class="mx-auto w-full max-w-6xl"
	>
		<x-contents.media.media-figure
			:asset="$asset"
			class="w-full"
			sizes="(min-width: 72rem) 72rem, 100vw"
		/>
	</div>
</x-narsil::ui.container.container-root>
