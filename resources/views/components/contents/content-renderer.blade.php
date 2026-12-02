@if ($registeredComponent)
    <x-dynamic-component
        :component="$registeredComponent"
        :content-data="$contentData"
        :node-id="$nodeId"
        {{ $attributes->twMerge() }}
    />
@elseif ($contentView)
    @if ($contentView === 'components.contents.accordion.accordion-root')
		<x-contents.accordion.accordion-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.button.button-root')
		<x-contents.button.button-root
			:content-data="$contentData"
			:node-id="$nodeId"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.call-to-action.call-to-action-root')
		<x-contents.call-to-action.call-to-action-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.form.form-root')
		<x-contents.form.form-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.hero-header.hero-header-root')
		<x-contents.hero-header.hero-header-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.headline.headline-root')
		<x-contents.headline.headline-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.media.media-root')
		<x-contents.media.media-root
			:content-data="$contentData"
			:node-id="$nodeId"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.text.text-root')
		<x-contents.text.text-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@elseif ($contentView === 'components.contents.navigation.navigation-root')
		<x-contents.navigation.navigation-root
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			:pages="$pages"
		/>
	@elseif ($contentView === 'components.contents.text-media.text-media-root')
		<x-contents.text-media.text-media-root
			:content-data="$contentData"
			:node-id="$nodeId"
			:padding-bottom="$paddingBottom"
			:padding-top="$paddingTop"
			{{ $attributes->twMerge() }}
		/>
	@endif
@endif
