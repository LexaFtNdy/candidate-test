'use strict';

/**
 * Plot result from the beam analysis calculation into a graph using Chart.js
 */
class AnalysisPlotter {
    constructor(container) {
        this.container = container;
        this.chart = null;
    }

    /**
     * Plot equation.
     *
     * @param {Object{beam : Beam, load : float, equation: Function}}  The equation data
     */
    plot(data) {
        var canvas = document.getElementById(this.container);
        var beam = data.beam;
        var equation = data.equation;

        var L1 = beam.primarySpan;
        var L2 = beam.secondarySpan;
        var totalLength = (isNaN(L2) || L2 === 0) ? L1 : L1 + L2;
        var isTwoSpan = !isNaN(L2) && L2 > 0;

        var numPoints = 200;
        var step = totalLength / numPoints;
        var labels = [];
        var values = [];

        for (var i = 0; i <= numPoints; i++) {
            var x = i * step;
            if (x > totalLength) x = totalLength;

            var result = equation(x);
            labels.push(parseFloat(x.toFixed(4)));
            values.push(result.y !== null ? parseFloat(result.y.toFixed(6)) : null);
        }

        if (isTwoSpan) {
            var insertIdx = -1;
            for (var j = 0; j < labels.length; j++) {
                if (labels[j] >= L1) {
                    insertIdx = j;
                    break;
                }
            }

            if (insertIdx > 0 && Math.abs(labels[insertIdx] - L1) > 0.001) {
                var leftResult = equation(L1 - 0.0001);
                var rightResult = equation(L1);
                labels.splice(insertIdx, 0, parseFloat(L1.toFixed(4)));
                values.splice(insertIdx, 0, parseFloat(leftResult.y.toFixed(6)));
                labels.splice(insertIdx + 1, 0, parseFloat(L1.toFixed(4)));
                values.splice(insertIdx + 1, 0, parseFloat(rightResult.y.toFixed(6)));
            }
        }

        if (this.chart) {
            this.chart.destroy();
        }

        var chartLabel = this._getChartLabel();
        var borderColor = this._getBorderColor();

        this.chart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: chartLabel,
                    data: values,
                    borderColor: borderColor,
                    backgroundColor: borderColor + '33',
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: chartLabel,
                        font: { size: 16, weight: 'bold' }
                    },
                    legend: { display: false }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Position x (m)'
                        },
                        ticks: {
                            callback: function(value, index) {
                                var label = this.getLabelForValue(value);
                                return parseFloat(label) % 1 === 0 ? label : '';
                            },
                            maxTicksLimit: 20
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: this._getYAxisLabel()
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }

    _getChartLabel() {
        if (this.container.includes('deflection')) return 'Deflection (δ)';
        if (this.container.includes('shear')) return 'Shear Force (V*)';
        if (this.container.includes('bending')) return 'Bending Moment (M*)';
        return 'Analysis Result';
    }

    _getYAxisLabel() {
        if (this.container.includes('deflection')) return 'Deflection (mm)';
        if (this.container.includes('shear')) return 'Shear Force (kN)';
        if (this.container.includes('bending')) return 'Bending Moment (kN·m)';
        return 'Value';
    }

    _getBorderColor() {
        if (this.container.includes('deflection')) return '#2196F3';
        if (this.container.includes('shear')) return '#4CAF50';
        if (this.container.includes('bending')) return '#FF5722';
        return '#9C27B0';
    }
}