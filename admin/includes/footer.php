</div> <!-- container -->

<script>
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($statusLabels) ?>,
        datasets: [{
            data: <?= json_encode($statusData) ?>,
            backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
        }]
    },
    options: { plugins: { legend: { position: 'right' } } }
});

const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($typeLabels) ?>,
        datasets: [{
            data: <?= json_encode($typeData) ?>,
            backgroundColor: ['#007bff','#6f42c1','#17a2b8','#fd7e14','#20c997','#e83e8c']
        }]
    },
    options: { plugins: { legend: { position: 'right' } } }
});
</script>

</body>
</html>
