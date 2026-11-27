
@props(['name', 'label', 'value' => ''])

<div>
    <label for="{{ $name }}">{{ $label }}</label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>
