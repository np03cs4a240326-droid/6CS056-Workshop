
@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div>
    <label for="{{ $name }}">{{ $label }}</label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
    >

    @error($name)
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>
