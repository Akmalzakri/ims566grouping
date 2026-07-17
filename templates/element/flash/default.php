<?php

$message = h($message);

$icon = $params['icon'] ?? 'info';

$border = '#0d6efd';

switch ($icon) {

    case 'success':
        $border = '#198754';
        break;

    case 'error':
        $border = '#dc3545';
        break;

    case 'warning':
        $border = '#fd7e14';
        break;

    case 'info':
        $border = '#0d6efd';
        break;
}

?>

<script>

Swal.fire({

    toast: true,

    position: 'bottom-left',

    icon: '<?= $icon ?>',

    title: '<?= $message ?>',

    showConfirmButton: false,

    timer: 2500,

    timerProgressBar: true,

    background: '#ffffff',

    color: '#212529',

    width: '420px',

    customClass: {

        popup: 'modstop-toast'

    },

    didOpen: (toast) => {

        toast.style.borderLeft = '6px solid <?= $border ?>';

        toast.style.borderRadius = '12px';

        toast.style.boxShadow = '0 12px 30px rgba(0,0,0,.20)';

        toast.style.padding = '15px';

    }

});

</script>