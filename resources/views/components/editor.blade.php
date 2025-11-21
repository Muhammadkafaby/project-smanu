@props(['name' => 'content', 'content' => ''])

<link rel="stylesheet" href="{{ asset('editor/editor.css') }}">
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<script src="{{ asset('editor/editor.js') }}"></script>

<div class="custom-editor-wrapper">
    <input type="hidden" name="{{ $name }}" value="{{ $content }}">
    <div class="custom-editor">{!! $content !!}</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.currentScript.closest('.custom-editor-wrapper');
    const hiddenInput = wrapper.querySelector('input[type=hidden]');
    const editorContent = wrapper.querySelector('.editor-content');

    wrapper.closest('form')?.addEventListener('submit', function () {
        hiddenInput.value = editorContent.innerHTML;
    });
});
</script>
