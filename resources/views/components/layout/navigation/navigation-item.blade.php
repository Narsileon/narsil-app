@if ($nested)
	@if ($children !== [])
		<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-root>
			<div
				class="flex items-center"
			>
				<x-narsil::ui.dropdown-menu.dropdown-menu-item
					:href="$url"
					class="w-auto min-w-0 flex-1"
				>
					{{ $title }}
				</x-narsil::ui.dropdown-menu.dropdown-menu-item>
				<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-trigger
					:aria-label="'Show ' . $title . ' pages'"
					aria-haspopup="menu"
					class="h-9 w-9 justify-center px-0"
					x-bind:aria-expanded="dropdownSubmenuOpen"
				>
					<x-narsil::ui.icon.icon-root
						name="fa-solid-chevron-right"
					/>
				</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-trigger>
			</div>
			<x-narsil::ui.dropdown-menu.dropdown-menu-portal
				x-on:click.stop=""
			>
				<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-positioner>
					<x-narsil::ui.dropdown-menu.dropdown-menu-submenu-popup>
						@foreach ($children as $child)
							<x-layout.navigation.navigation-item
								:item="$child"
								nested
							/>
						@endforeach
					</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-popup>
				</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-positioner>
			</x-narsil::ui.dropdown-menu.dropdown-menu-portal>
		</x-narsil::ui.dropdown-menu.dropdown-menu-submenu-root>
	@else
		<x-narsil::ui.dropdown-menu.dropdown-menu-item
			:href="$url"
		>
			{{ $title }}
		</x-narsil::ui.dropdown-menu.dropdown-menu-item>
	@endif
@else
	<x-narsil::ui.navigation-menu.navigation-menu-item
		class="w-full md:w-auto"
	>
		@if ($children !== [])
			<div
				class="flex w-full items-center gap-1 md:w-auto"
			>
				<x-narsil::ui.navigation-menu.navigation-menu-link
					:data-active="$active ? 'true' : null"
					:href="$url"
					class="h-9 min-w-0 flex-1 px-2.5 py-1.5 md:flex-none"
				>
					{{ $title }}
				</x-narsil::ui.navigation-menu.navigation-menu-link>
				<x-narsil::ui.dropdown-menu.dropdown-menu-root>
					<x-narsil::ui.dropdown-menu.dropdown-menu-trigger
						:aria-label="'Toggle ' . $title . ' submenu'"
						size="icon"
						variant="ghost"
					>
						<x-narsil::ui.icon.icon-root
							name="fa-regular-chevron-down"
						/>
					</x-narsil::ui.dropdown-menu.dropdown-menu-trigger>
					<x-narsil::ui.dropdown-menu.dropdown-menu-portal>
						<x-narsil::ui.dropdown-menu.dropdown-menu-positioner>
							<x-narsil::ui.dropdown-menu.dropdown-menu-popup>
								@foreach ($children as $child)
									<x-layout.navigation.navigation-item
										:item="$child"
										nested
									/>
								@endforeach
							</x-narsil::ui.dropdown-menu.dropdown-menu-popup>
						</x-narsil::ui.dropdown-menu.dropdown-menu-positioner>
					</x-narsil::ui.dropdown-menu.dropdown-menu-portal>
				</x-narsil::ui.dropdown-menu.dropdown-menu-root>
			</div>
		@else
			<x-narsil::ui.navigation-menu.navigation-menu-link
				:data-active="$active ? 'true' : null"
				:href="$url"
				class="h-9 w-full px-2.5 py-1.5 md:w-auto"
			>
				{{ $title }}
			</x-narsil::ui.navigation-menu.navigation-menu-link>
		@endif
	</x-narsil::ui.navigation-menu.navigation-menu-item>
@endif
