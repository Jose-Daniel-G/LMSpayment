<?php $__env->startSection('title', 'Mi Calendario'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1 class="m-0 text-dark">Mi Calendario</h1>
    <p class="text-muted small mb-0">Clases programadas y eventos académicos de tus cursos</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('vendor/fullcalendar/main.min.css')); ?>">
<style>
    #calendario-estudiante { background: #fff; padding: 10px; border-radius: 4px; }
    .fc-event { cursor: pointer; border: none; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card card-outline card-primary">
    <div class="card-body">
        <div id="calendario-estudiante"></div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <span class="badge" style="background:#3490dc;color:#fff;">&nbsp;&nbsp;</span> Clase programada
        <span class="badge ml-3" style="background:#dc3545;color:#fff;">&nbsp;&nbsp;</span> Evento académico (examen, entrega, festivo)
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="<?php echo e(asset('vendor/fullcalendar/main.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/fullcalendar/locales/es.js')); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendario-estudiante');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'es',
        height: 650,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridWeek,dayGridMonth',
        },
        events: function (info, successCallback, failureCallback) {
            fetch(`<?php echo e(route('estudiante.calendario.eventos')); ?>?start=${info.startStr}&end=${info.endStr}`, {
                headers: { 'Accept': 'application/json' },
            })
                .then(res => res.json())
                .then(data => successCallback(data))
                .catch(err => failureCallback(err));
        },
        eventClick: function (info) {
            const props = info.event.extendedProps;
            let detalle = `${info.event.title}\n\nTipo: ${props.tipo ?? ''}`;
            if (props.curso) detalle += `\nCurso: ${props.curso}`;
            if (props.profesor) detalle += `\nProfesor: ${props.profesor}`;
            if (props.lugar) detalle += `\nLugar: ${props.lugar}`;
            if (props.descripcion) detalle += `\n\n${props.descripcion}`;
            alert(detalle);
        },
    });

    calendar.render();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\www\Remanente-LMS\resources\views/estudiante/calendario/index.blade.php ENDPATH**/ ?>