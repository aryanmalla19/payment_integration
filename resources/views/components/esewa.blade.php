<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="visibility:hidden;">
<form id="esewaForm" action="{{ $url }}" method="POST">
    @foreach($payload as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
</form>

<script>
    document.getElementById('esewaForm').submit();
</script>
</body>
</html>
