<div>
    <textarea id="{{ $name }}" name="{{ $name }}">{{ $value }}</textarea>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            tinymce.init({!! $config !!});
        });
    </script>
</div>
