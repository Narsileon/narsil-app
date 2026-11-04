@if ($pages !== [])
	<x-narsil::ui.container.container-root
		{{ $attributes->twMerge($containerPadding)->merge([
		    'data-narsil-node' => $nodeId,
		]) }}
	>
		<x-narsil::ui.navigation-menu.navigation-menu-root
			aria-label="{{ trans('narsil::ui.navigation') }}"
			class="mx-auto w-full max-w-3xl"
		>
			<x-narsil::ui.navigation-menu.navigation-menu-list
				class="flex-col items-stretch gap-2"
			>
				@foreach ($pages as $page)
					@if (!empty($page['url']))
						<x-narsil::ui.navigation-menu.navigation-menu-item>
							<x-narsil::ui.navigation-menu.navigation-menu-link
								:href="$page['url']"
								class="h-auto min-h-9 justify-start font-semibold"
							>
								{{ $page['title'] }}
							</x-narsil::ui.navigation-menu.navigation-menu-link>
						</x-narsil::ui.navigation-menu.navigation-menu-item>
					@endif
				@endforeach
			</x-narsil::ui.navigation-menu.navigation-menu-list>
		</x-narsil::ui.navigation-menu.navigation-menu-root>
	</x-narsil::ui.container.container-root>
@endif
