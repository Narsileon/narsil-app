@php
	$fieldClasses = $fieldType === 'checkbox' ? 'flex-row-reverse items-center justify-end gap-2' : 'flex-col gap-2';
@endphp

<div
	{{ $attributes->twMerge(
	        'md:col-span-' .
	            max(1, min(12, (int) (($fieldData['width'] ?? 100) / 8.333))) .
	            ' ' .
	            $fieldClasses .
	            ' ' .
	            ($fieldData['className'] ?? '') .
	            ' col-span-full flex',
	    )->merge([
	        'data-slot' => 'form-field',
	    ]) }}
>
	@if ($fieldType === 'switch')
		<x-narsil::blocks.switch.switch-root
			:checked="$fieldInput['defaultValue'] ?? false"
			:name="$fieldName"
			:required="$isRequired"
			:value="$fieldInput['value'] ?? '1'"
			class="flex-row-reverse items-center justify-end gap-2"
		>
			<span>
				{{ $label }}
			</span>
			@if ($isRequired)
				<x-narsil::ui.label.label-required />
			@endif
		</x-narsil::blocks.switch.switch-root>
	@else
		<x-narsil::blocks.label.label-root
			:for="$fieldName"
			:required="$isRequired"
		>
			{{ $label }}
		</x-narsil::blocks.label.label-root>
		@if (in_array($fieldType, ['textarea', 'rich-text'], true))
			<x-narsil::ui.textarea.textarea-root
				:required="$isRequired"
				id="{{ $fieldName }}"
				name="{{ $fieldName }}"
				placeholder="{{ $fieldInput['placeholder'] ?? '' }}"
			>
				{{ $fieldInput['defaultValue'] ?? '' }}
			</x-narsil::ui.textarea.textarea-root>
		@endif
		@if ($fieldType === 'select')
			<x-narsil::blocks.select.select-root
				:id="$fieldName"
				:name="$fieldName"
				:options="$fieldOptions"
				:placeholder="$fieldInput['placeholder'] ?? null"
				:required="$isRequired"
				:value="$fieldInput['defaultValue'] ?? ''"
			/>
		@endif
		@if ($fieldType === 'checkbox')
			<x-narsil::blocks.checkbox.checkbox-root
				:checked="$fieldInput['defaultValue'] ?? false"
				:id="$fieldName"
				:name="$fieldName"
				:value="$fieldInput['value'] ?? '1'"
			/>
		@endif
		@if (!in_array($fieldType, ['textarea', 'rich-text', 'select', 'checkbox'], true))
			<x-narsil::ui.input.input-root
				:required="$isRequired"
				id="{{ $fieldName }}"
				name="{{ $fieldName }}"
				placeholder="{{ $fieldInput['placeholder'] ?? '' }}"
				type="{{ $htmlType }}"
				value="{{ $fieldInput['defaultValue'] ?? '' }}"
			/>
		@endif
	@endif
</div>
