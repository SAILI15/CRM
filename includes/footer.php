</div> <!-- container -->

<!-- Global JS -->
<script src="/crm/assets/js/main.js"></script>

<!-- Page-specific JS -->
<?php
if (isset($pageJS)) {
    if (!is_array($pageJS)) {
        $pageJS = [$pageJS];
    }
    foreach ($pageJS as $js) {
        echo '<script src="/crm/' . htmlspecialchars($js) . '"></script>';
    }
}
?>
</body>
</html>