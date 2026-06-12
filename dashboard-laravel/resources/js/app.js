const canvas = document.querySelector('#revenueChart');

if (canvas) {
    const sales = JSON.parse(canvas.dataset.sales);
    const context = canvas.getContext('2d');
    const resizeObserver = new ResizeObserver(drawChart);

    resizeObserver.observe(canvas.parentElement);

    function drawChart() {
        const bounds = canvas.parentElement.getBoundingClientRect();
        const ratio = window.devicePixelRatio || 1;
        const width = Math.max(bounds.width, 320);
        const height = Math.max(bounds.height, 240);
        const padding = { top: 18, right: 18, bottom: 38, left: 48 };
        const chartWidth = width - padding.left - padding.right;
        const chartHeight = height - padding.top - padding.bottom;
        const x = (index) => padding.left + (index * chartWidth) / (sales.length - 1);
        const y = (value) => padding.top + chartHeight - ((value - 350) / 450) * chartHeight;

        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);
        context.font = '10px Inter, Segoe UI, sans-serif';
        context.textBaseline = 'middle';

        [400, 500, 600, 700, 800].forEach((value) => {
            const position = y(value);
            context.beginPath();
            context.strokeStyle = '#e3e9f1';
            context.lineWidth = 1;
            context.moveTo(padding.left, position);
            context.lineTo(width - padding.right, position);
            context.stroke();
            context.fillStyle = '#7b8799';
            context.textAlign = 'right';
            context.fillText(value, padding.left - 9, position);
        });

        sales.forEach((item, index) => {
            context.fillStyle = '#7b8799';
            context.textAlign = 'center';
            context.fillText(item.short_month, x(index), height - 14);
        });

        const gradient = context.createLinearGradient(0, padding.top, 0, padding.top + chartHeight);
        gradient.addColorStop(0, 'rgba(49, 95, 221, .24)');
        gradient.addColorStop(1, 'rgba(49, 95, 221, 0)');
        context.beginPath();
        sales.forEach((item, index) => context[index ? 'lineTo' : 'moveTo'](x(index), y(item.revenue)));
        context.lineTo(x(sales.length - 1), padding.top + chartHeight);
        context.lineTo(x(0), padding.top + chartHeight);
        context.closePath();
        context.fillStyle = gradient;
        context.fill();

        context.beginPath();
        sales.forEach((item, index) => context[index ? 'lineTo' : 'moveTo'](x(index), y(item.revenue)));
        context.strokeStyle = '#315fdd';
        context.lineWidth = 3;
        context.lineJoin = 'round';
        context.lineCap = 'round';
        context.stroke();

        sales.forEach((item, index) => {
            context.beginPath();
            context.arc(x(index), y(item.revenue), 4, 0, Math.PI * 2);
            context.fillStyle = '#fff';
            context.fill();
            context.strokeStyle = '#315fdd';
            context.lineWidth = 2.5;
            context.stroke();
        });

        const peakIndex = sales.findIndex((item) => item.revenue === Math.max(...sales.map((item) => item.revenue)));
        context.fillStyle = '#172033';
        context.font = '700 10px Inter, Segoe UI, sans-serif';
        context.fillText(`Rp${sales[peakIndex].revenue} jt`, x(peakIndex), y(sales[peakIndex].revenue) - 14);
    }
}
