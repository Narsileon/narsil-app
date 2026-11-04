@php
	use Narsil\Cms\Enums\ContentElements\MediaPosition;

	$containerPadding = match (true) {
	    $paddingTop === 'lg' || $paddingBottom === 'lg'
	        => 'pt-16 pb-16 md:pt-24 md:pb-24 lg:pt-32 lg:pb-32 xl:pt-40 xl:pb-40',
	    $paddingTop === 'md' || $paddingBottom === 'md'
	        => 'pt-8 pb-8 md:pt-12 md:pb-12 lg:pt-16 lg:pb-16 xl:pt-20 xl:pb-20',
	    $paddingTop === 'sm' || $paddingBottom === 'sm' => 'pt-4 pb-4 md:pt-6 md:pb-6 lg:pt-8 lg:pb-8 xl:pt-10 xl:pb-10',
	    default => '',
	};

	$layoutClasses = match ($mediaPosition) {
	    MediaPosition::IN_TEXT_LEFT, MediaPosition::IN_TEXT_RIGHT => '',
	    MediaPosition::BESIDE_TEXT_LEFT, MediaPosition::BESIDE_TEXT_RIGHT => 'flex flex-col items-start gap-6 lg:flex-row',
	    default => 'flex flex-col gap-6',
	};

	$mediaClasses = match ($mediaPosition) {
	    MediaPosition::ABOVE_LEFT => 'order-1 w-full self-start md:w-1/2',
	    MediaPosition::ABOVE_RIGHT => 'order-1 w-full self-end md:w-1/2',
	    MediaPosition::ABOVE_CENTER => 'order-1 w-full self-center md:w-1/2',
	    MediaPosition::BELOW_LEFT => 'order-2 w-full self-start md:w-1/2',
	    MediaPosition::BELOW_RIGHT => 'order-2 w-full self-end md:w-1/2',
	    MediaPosition::BELOW_CENTER => 'order-2 w-full self-center md:w-1/2',
	    MediaPosition::IN_TEXT_LEFT => 'float-left pr-6 w-1/2',
	    MediaPosition::IN_TEXT_RIGHT => 'float-right pl-6 w-1/2',
	    MediaPosition::BESIDE_TEXT_RIGHT => 'order-1 w-full lg:order-2 lg:w-1/2',
	    default => 'order-1 w-full lg:w-1/2',
	};

	$contentClasses = match ($mediaPosition) {
	    MediaPosition::IN_TEXT_LEFT, MediaPosition::IN_TEXT_RIGHT => 'w-full',
	    MediaPosition::ABOVE_CENTER, MediaPosition::ABOVE_LEFT, MediaPosition::ABOVE_RIGHT => 'order-2 w-full',
	    MediaPosition::BELOW_CENTER, MediaPosition::BELOW_LEFT, MediaPosition::BELOW_RIGHT => 'order-1 w-full',
	    MediaPosition::BESIDE_TEXT_LEFT => 'order-2 w-full lg:w-1/2',
	    MediaPosition::BESIDE_TEXT_RIGHT => 'order-2 w-full lg:order-1 lg:w-1/2',
	    default => 'order-2 w-full',
	};
@endphp

<x-narsil::ui.container.container-root
	{{ $attributes->twMerge($containerPadding)->merge([
	    'data-slot' => 'text-media-root',
	    'data-narsil-node' => $nodeId,
	]) }}
>
	<div
		class="{{ $layoutClasses }} mx-auto w-full max-w-6xl lg:gap-6"
	>
		@if ($mediaAsset && !in_array($mediaPosition, [MediaPosition::IN_TEXT_LEFT, MediaPosition::IN_TEXT_RIGHT], true))
			<x-contents.media.media-figure
				:asset="$mediaAsset"
				class="{{ $mediaClasses }}"
				sizes="(min-width: 72rem) 36rem, (min-width: 64rem) 50vw, 100vw"
			/>
		@endif
		<div
			class="{{ $contentClasses }}"
		>
			<x-blocks.headline.headline-root
				:level="$contentData['heading']['level']"
				:subtitle="$contentData['heading']['subtitle'] ?? null"
				:variant="$contentData['heading']['style']"
			>
				{{ $contentData['heading']['title'] ?? '' }}
			</x-blocks.headline.headline-root>
			<div
				class="mt-4 flow-root"
			>
				@if ($mediaAsset && in_array($mediaPosition, [MediaPosition::IN_TEXT_LEFT, MediaPosition::IN_TEXT_RIGHT], true))
					<x-contents.media.media-figure
						:asset="$mediaAsset"
						class="{{ $mediaClasses }}"
						sizes="(min-width: 72rem) 36rem, 50vw"
					/>
				@endif
				<x-narsil::ui.rich-text.rich-text-root
					:html="$contentData['text'] ?? ''"
				/>
			</div>
		</div>
	</div>
</x-narsil::ui.container.container-root>
