@extends('backend.layouts.app')

@section('title', 'Báo Cáo Doanh Thu')

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ── Dual-Line Chart: Net Revenue vs Gross Profit ──────────────────────
            const chartLabels = @json($chartData->pluck('date'));
            const chartNetRev = @json($chartData->pluck('net_rev'));
            const chartProfit = @json($chartData->pluck('profit'));

            const lineCtx = document.getElementById('lineChart').getContext('2d');

            // Create professional gradients
            const gradNet = lineCtx.createLinearGradient(0, 0, 0, 320);
            gradNet.addColorStop(0, 'rgba(59, 130, 246, 0.18)');
            gradNet.addColorStop(1, 'rgba(59, 130, 246, 0.001)');

            const gradProfit = lineCtx.createLinearGradient(0, 0, 0, 320);
            gradProfit.addColorStop(0, 'rgba(16, 185, 129, 0.15)');
            gradProfit.addColorStop(1, 'rgba(16, 185, 129, 0.001)');

            window.actualLabels = chartLabels;
            window.actualNetRev = chartNetRev;
            window.actualProfit = chartProfit;
            window.gradNet = gradNet;
            window.gradProfit = gradProfit;

            window.revenueChart = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Doanh thu thuần',
                            data: chartNetRev,
                            borderColor: '#3b82f6',
                            backgroundColor: gradNet,
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#3b82f6',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        },
                        {
                            label: 'Lợi nhuận gộp',
                            data: chartProfit,
                            borderColor: '#10b981',
                            backgroundColor: gradProfit,
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#10b981',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 7,
                            pointHoverBackgroundColor: '#10b981',
                            pointHoverBorderColor: '#ffffff',
                            pointHoverBorderWidth: 2,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 20,
                                font: { family: 'Inter, system-ui, sans-serif', size: 12, weight: '600' },
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#ffffff',
                            titleFont: { family: 'Inter, system-ui, sans-serif', size: 13, weight: 'bold' },
                            bodyColor: '#e2e8f0',
                            bodyFont: { family: 'Inter, system-ui, sans-serif', size: 12 },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: true,
                            callbacks: {
                                label: ctx => '  ' + ctx.dataset.label + ': ' + Number(ctx.parsed.y).toLocaleString('vi-VN') + '₫',
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { family: 'Inter, system-ui, sans-serif', size: 11, color: '#64748b' }
                            }
                        },
                        y: {
                            grid: { color: 'rgba(226, 232, 240, 0.6)' },
                            ticks: {
                                font: { family: 'Inter, system-ui, sans-serif', size: 11, color: '#64748b' },
                                callback: v => Number(v).toLocaleString('vi-VN') + '₫',
                            },
                        },
                    },
                },
            });

            // ── Pie Chart: Payment Method Breakdown ───────────────────────────────
            const payLabels = @json($paymentBreakdown->pluck('payment_method'));
            const payTotals = @json($paymentBreakdown->pluck('total'));
            const payDisplayLabels = payLabels.map(m => {
                const map = { cod: 'COD (Tiền mặt)', vnpay: 'VNPay', bank: 'Chuyển khoản', wallet: 'Ví điện tử' };
                return map[m] || m;
            });

            const pieCtx = document.getElementById('pieChart').getContext('2d');
            new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: payDisplayLabels,
                    datasets: [{
                        data: payTotals,
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 15,
                                font: { family: 'Inter, system-ui, sans-serif', size: 11, weight: '600' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => '  ' + ctx.label + ': ' + Number(ctx.parsed).toLocaleString('vi-VN') + '₫',
                            },
                        },
                    },
                    cutout: '70%',
                },
            });

            // ── Date range toggle ─────────────────────────────────────────────────
            const rangeSelect = document.getElementById('date_range');
            const customRange = document.getElementById('custom-range');
            if (rangeSelect) {
                rangeSelect.addEventListener('change', function () {
                    customRange.style.display = (this.value === 'custom') ? 'flex' : 'none';
                });
                // Initialize
                customRange.style.display = (rangeSelect.value === 'custom') ? 'flex' : 'none';
            }

            // Initialize AI Modules
            loadAiAnomaly();
            loadAiSummary();
        });

        // ── Toggle Charts (Actual vs Forecast) ──────────────────────────────────
        function showActualChart() {
            document.getElementById('btn-chart-actual').classList.add('active');
            document.getElementById('btn-chart-forecast-7').classList.remove('active');
            document.getElementById('btn-chart-forecast-30').classList.remove('active');

            document.getElementById('forecast-insights').classList.add('d-none');

            window.revenueChart.data.labels = window.actualLabels;
            window.revenueChart.data.datasets = [
                {
                    label: 'Doanh thu thuần',
                    data: window.actualNetRev,
                    borderColor: '#3b82f6',
                    backgroundColor: window.gradNet,
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#3b82f6',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                },
                {
                    label: 'Lợi nhuận gộp',
                    data: window.actualProfit,
                    borderColor: '#10b981',
                    backgroundColor: window.gradProfit,
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#10b981',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                }
            ];
            window.revenueChart.update();
        }

        async function showForecastChart(days) {
            document.getElementById('btn-chart-actual').classList.remove('active');
            document.getElementById('btn-chart-forecast-7').classList.toggle('active', days === 7);
            document.getElementById('btn-chart-forecast-30').classList.toggle('active', days === 30);

            const loader = document.getElementById('forecast-loading');
            loader.classList.remove('d-none');

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const response = await fetch("{{ route('admin.revenue.aiForecast') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ days: days })
                });

                loader.classList.add('d-none');

                if (!response.ok) {
                    const errData = await response.json().catch(() => ({}));
                    throw new Error(errData.message || 'Không thể tải dữ liệu dự báo từ AI');
                }

                const data = await response.json();
                if (data.success && data.forecast) {
                    const historyData = data.history_last_7;
                    const forecastData = data.forecast;

                    const actualLength = historyData.length;
                    const forecastLength = forecastData.length;

                    const labels = [...historyData.map(d => {
                        const parts = d.date.split('-');
                        return parts[2] + '/' + parts[1];
                    }), ...forecastData.map(f => {
                        const parts = f.date.split('-');
                        return parts[2] + '/' + parts[1] + ' (DB)';
                    })];

                    const netRevActual = [...historyData.map(d => d.revenue), ...Array(forecastLength).fill(null)];

                    const lastActualVal = historyData[actualLength - 1].revenue;
                    const netRevForecast = [...Array(actualLength - 1).fill(null), lastActualVal, ...forecastData.map(f => f.forecasted_revenue)];
                    const upperBound = [...Array(actualLength - 1).fill(null), lastActualVal, ...forecastData.map(f => f.upper_bound)];
                    const lowerBound = [...Array(actualLength - 1).fill(null), lastActualVal, ...forecastData.map(f => f.lower_bound)];

                    window.revenueChart.data.labels = labels;
                    window.revenueChart.data.datasets = [
                        {
                            label: 'Doanh thu thực tế (7 ngày qua)',
                            data: netRevActual,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.08)',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 4
                        },
                        {
                            label: 'Dự báo doanh thu thuần',
                            data: netRevForecast,
                            borderColor: '#8b5cf6',
                            borderDash: [5, 5],
                            borderWidth: 3,
                            tension: 0.35,
                            fill: false,
                            pointRadius: 4,
                            pointBackgroundColor: '#8b5cf6'
                        },
                        {
                            label: 'Cận trên (Vùng tin cậy)',
                            data: upperBound,
                            borderColor: 'rgba(139, 92, 246, 0.15)',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: false,
                            tension: 0.35
                        },
                        {
                            label: 'Cận dưới (Vùng tin cậy)',
                            data: lowerBound,
                            borderColor: 'rgba(139, 92, 246, 0.15)',
                            borderWidth: 1,
                            pointRadius: 0,
                            fill: '-1',
                            backgroundColor: 'rgba(139, 92, 246, 0.05)',
                            tension: 0.35
                        }
                    ];
                    window.revenueChart.update();

                    if (data.insights) {
                        document.getElementById('forecast-insights').classList.remove('d-none');
                        document.getElementById('forecast-insights-content').innerHTML = marked.parse(data.insights);
                    }
                } else {
                    throw new Error(data.message || 'Lỗi dữ liệu dự báo');
                }
            } catch (err) {
                loader.classList.add('d-none');
                alert(err.message || 'Có lỗi xảy ra khi thực hiện dự báo doanh thu.');
            }
        }

        // ── AI Auto Anomaly (Nghiệp vụ 3) ──────────────────────────────────────
        async function loadAiAnomaly() {
            const container = document.getElementById('ai-anomaly-container');
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch("{{ route('admin.revenue.aiAnomaly') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        container.classList.remove('d-none');
                        if (data.anomaly) {
                            const alertClass = data.level === 'red' ? 'danger' : 'warning';
                            const iconClass = data.level === 'red' ? 'exclamation-octagon-fill' : 'exclamation-triangle-fill';
                            const titleText = data.level === 'red' ? 'Cảnh báo biến động tài chính nghiêm trọng' : 'Chú ý: Phát hiện biến động vận hành';
                            const bgStyle = data.level === 'green' ? 'rgba(16, 185, 129, 0.08)' : 'rgba(245, 158, 11, 0.08)';
                            const borderStyle = data.level === 'green' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(245, 158, 11, 0.3)';

                            container.innerHTML = `
                                <div class="alert alert-${alertClass} border shadow-sm p-4" style="border-radius: 14px; background: ${bgStyle}; border-color: ${borderStyle} !important;">
                                    <div class="d-flex gap-3">
                                        <i class="bi bi-${iconClass} text-${alertClass} fs-2"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold text-${alertClass} mb-2">${titleText}</h6>
                                            <p class="mb-3 text-slate-800 fw-semibold">${data.message}</p>
                                            <hr style="border-color: rgba(0,0,0,0.1);">
                                            <div class="markdown-body small text-slate-700" style="line-height: 1.6;">
                                                ${marked.parse(data.analysis)}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else {
                            container.innerHTML = `
                                <div class="alert alert-success border shadow-sm py-2 px-3 mb-0 d-inline-flex align-items-center gap-2" style="border-radius: 8px; background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.2) !important; font-size: 0.82rem;">
                                    <i class="bi bi-shield-fill-check text-success"></i>
                                    <span class="text-success fw-bold">Hệ thống an toàn: Không phát hiện biến động tài chính hay tỷ lệ hủy đơn bất thường hôm nay.</span>
                                </div>
                            `;
                        }
                    }
                }
            } catch (e) {
                console.error('Failed to load anomaly detection', e);
            }
        }

        // ── AI Executive Summary Auto Load (Nghiệp vụ 1) ──────────────────────
        async function loadAiSummary() {
            const card = document.getElementById('ai-summary-card');
            const skeleton = document.getElementById('ai-summary-skeleton');
            const content = document.getElementById('ai-summary-content');

            skeleton.classList.remove('d-none');
            content.classList.add('d-none');
            card.classList.remove('d-none');

            const dateRange = document.querySelector('select[name="date_range"]')?.value || '30days';
            const startDate = document.querySelector('input[name="start_date"]')?.value || '';
            const endDate = document.querySelector('input[name="end_date"]')?.value || '';
            const categoryId = document.querySelector('select[name="category_id"]')?.value || '';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch("{{ route('admin.revenue.aiSummary') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        date_range: dateRange,
                        start_date: startDate,
                        end_date: endDate,
                        category_id: categoryId
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.summary) {
                        skeleton.classList.add('d-none');
                        content.innerHTML = marked.parse(data.summary);
                        content.classList.remove('d-none');
                    } else {
                        throw new Error(data.message || 'Lỗi không xác định');
                    }
                } else {
                    throw new Error('Lỗi phản hồi hệ thống');
                }
            } catch (e) {
                skeleton.classList.add('d-none');
                content.innerHTML = `<p class="text-danger small mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Không thể tự động tải báo cáo tóm tắt từ AI: ${e.message}</p>`;
                content.classList.remove('d-none');
            }
        }

        // ── AI Natural Language Query Form Submission (Nghiệp vụ 2) ──────────
        async function submitAiNlq(event) {
            event.preventDefault();
            const input = document.getElementById('ai-nlq-input');
            const question = input.value.trim();
            if (!question) { input.focus(); return; }

            const outputBox = document.getElementById('ai-analysis-output');
            const resultBox = document.getElementById('ai-analysis-result');
            const spinner = document.getElementById('ai-analysis-spinner');
            const loadingText = document.getElementById('ai-analysis-loading-text');
            const resultHeader = document.getElementById('ai-result-header');
            const submitBtn = document.getElementById('nlq-submit-btn');

            // UI: show output
            outputBox.classList.remove('d-none');
            outputBox.style.animation = 'fadeIn 0.3s ease-in';
            resultBox.innerHTML = '';
            if (resultHeader) resultHeader.classList.add('d-none');
            spinner.classList.remove('d-none');
            loadingText.innerHTML = '<i class="bi bi-database-fill me-2 spin"></i>AI đang truy vấn dữ liệu thực tế...';
            if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Đang xử lý'; }

            // Rotate loading texts
            const loadingMsgs = [
                '<i class="bi bi-database-fill me-2 spin"></i>AI đang phân tích câu hỏi...',
                '<i class="bi bi-cpu me-2 spin"></i>Đang xây dựng truy vấn SQL...',
                '<i class="bi bi-table me-2 spin"></i>Đang truy xuất dữ liệu từ database...',
                '<i class="bi bi-robot me-2 spin"></i>CFO AI đang tổng hợp câu trả lời...',
            ];
            let msgIdx = 0;
            const msgTimer = setInterval(() => {
                msgIdx = (msgIdx + 1) % loadingMsgs.length;
                loadingText.innerHTML = loadingMsgs[msgIdx];
            }, 2500);

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch("{{ route('admin.revenue.aiQuery') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ question: question })
                });

                clearInterval(msgTimer);
                spinner.classList.add('d-none');

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || `Lỗi HTTP ${response.status}`);
                }

                if (data.success) {
                    // ── Render result header ──
                    if (resultHeader) {
                        resultHeader.classList.remove('d-none');
                        // Row count badge
                        const badge = document.getElementById('ai-row-count-badge');
                        if (badge && data.row_count != null) {
                            badge.textContent = data.row_count + ' dòng dữ liệu';
                            badge.classList.remove('d-none');
                        }
                        // SQL explanation
                        const explainBtn = document.getElementById('sql-explain-btn');
                        const explainText = document.getElementById('sql-explanation-text');
                        if (data.sql_explanation && explainBtn && explainText) {
                            explainText.textContent = data.sql_explanation;
                            explainBtn.classList.remove('d-none');
                        } else if (explainBtn) {
                            explainBtn.classList.add('d-none');
                        }
                    }

                    // ── Render markdown answer ──
                    resultBox.innerHTML = marked.parse(data.answer || '');
                    outputBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    throw new Error(data.message || 'AI không trả về kết quả hợp lệ');
                }
            } catch (e) {
                clearInterval(msgTimer);
                spinner.classList.add('d-none');
                if (resultHeader) resultHeader.classList.add('d-none');
                resultBox.innerHTML = `
                    <div class="alert alert-danger border-0 m-3" style="background: rgba(239,68,68,0.13);">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Lỗi:</strong> ${e.message}
                        <div class="mt-2 small text-slate-400">Đảm bảo GEMINI_API_KEY đã được cấu hình trong .env và thử lại.</div>
                    </div>`;
            } finally {
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = '<i class="bi bi-send-fill me-1"></i>Hỏi AI'; }
            }
        }

        // Chip suggestion
        function useNlqSuggestion(el) {
            const text = el ? el.innerText.trim().replace(/^[^\s]+\s/, '') : '';
            const input = document.getElementById('ai-nlq-input');
            if (input && text) {
                input.value = text;
                updateNlqCounter(input);
                input.focus();
            }
        }

        // Character counter
        function updateNlqCounter(el) {
            const counter = document.getElementById('nlq-char-counter');
            if (counter && el) {
                const len = el.value.length;
                counter.textContent = len + ' / 500';
                counter.style.color = len > 450 ? '#f87171' : '#64748b';
            }
        }

        // Toggle SQL explanation box
        function toggleSqlExplanation() {
            const box = document.getElementById('sql-explanation-box');
            const btn = document.getElementById('sql-explain-btn');
            if (!box) return;
            const hidden = box.classList.toggle('d-none');
            if (btn) btn.innerHTML = (hidden ? '<i class="bi bi-code-slash me-1"></i>Xem giải thích truy vấn' : '<i class="bi bi-code-slash me-1"></i>Ẩn giải thích');
        }

        // Clear result
        function clearNlqResult() {
            const outputBox = document.getElementById('ai-analysis-output');
            const resultHeader = document.getElementById('ai-result-header');
            const resultBox = document.getElementById('ai-analysis-result');
            if (outputBox) outputBox.classList.add('d-none');
            if (resultHeader) resultHeader.classList.add('d-none');
            if (resultBox) resultBox.innerHTML = '';
            const input = document.getElementById('ai-nlq-input');
            if (input) { input.value = ''; updateNlqCounter(input); input.focus(); }
        }

        // Enter = submit, Shift+Enter = newline for textarea
        document.addEventListener('DOMContentLoaded', () => {
            const nlqInput = document.getElementById('ai-nlq-input');
            if (nlqInput) {
                nlqInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        document.getElementById('ai-nlq-form')?.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
                    }
                });
            }
        });


        // ── Print A4 ─────────────────────────────────────────────────────────────
        function printReport() {
            window.print();
        }

        // ── AI Financial Advisor AJAX Handler - Enhanced Version ──────────────────────────────────
        async function runAiAnalysis(type, buttonElement) {
            const outputBox = document.getElementById('ai-analysis-output');
            const resultBox = document.getElementById('ai-analysis-result');
            const spinner = document.getElementById('ai-analysis-spinner');
            const loadingText = document.getElementById('ai-analysis-loading-text');

            // Status texts với emojis
            const statusTexts = [
                "🔍 Đang trích xuất dữ liệu doanh thu & lợi nhuận...",
                "📊 Đang phân tích biên lợi nhuận các dòng sản phẩm...",
                "💳 Đang kiểm tra cơ cấu thanh toán & hành vi khách hàng...",
                "🏷️ Đang đánh giá hiệu quả các chiến dịch khuyến mãi...",
                "🤖 CFO AI đang soạn thảo khuyến nghị chiến lược...",
                "✨ Đang hoàn thiện báo cáo phân tích..."
            ];

            // Highlight button đang chọn
            document.querySelectorAll('.btn-ai-action').forEach(btn => {
                btn.style.opacity = '0.5';
                btn.style.pointerEvents = 'none';
            });
            if (buttonElement) {
                buttonElement.style.opacity = '1';
                buttonElement.style.transform = 'scale(1.05)';
            }

            // Show output box với animation
            outputBox.classList.remove('d-none');
            outputBox.style.animation = 'fadeIn 0.3s ease-in';
            resultBox.innerHTML = '';
            spinner.classList.remove('d-none');
            loadingText.innerHTML = '<i class="bi bi-cpu me-2 spin"></i>' + statusTexts[0];

            // Rotate loading messages
            let textIndex = 0;
            const textInterval = setInterval(() => {
                textIndex = (textIndex + 1) % statusTexts.length;
                loadingText.innerHTML = '<i class="bi bi-cpu me-2 spin"></i>' + statusTexts[textIndex];
            }, 3000);

            // Get filter params
            const dateRange = document.querySelector('select[name="date_range"]')?.value || '30days';
            const startDate = document.querySelector('input[name="start_date"]')?.value || '';
            const endDate = document.querySelector('input[name="end_date"]')?.value || '';
            const categoryId = document.querySelector('select[name="category_id"]')?.value || '';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (!csrfToken) {
                    throw new Error('CSRF token not found');
                }

                const response = await fetch("{{ route('admin.revenue.aiAnalyze') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        type: type,
                        date_range: dateRange,
                        start_date: startDate,
                        end_date: endDate,
                        category_id: categoryId
                    })
                });

                clearInterval(textInterval);
                spinner.classList.add('d-none');

                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({}));
                    throw new Error(errorData.message || `HTTP Error: ${response.status}`);
                }

                const data = await response.json();

                if (data.success && data.analysis) {
                    // Success - render markdown
                    resultBox.innerHTML = marked.parse(data.analysis);

                    // Add success indicator
                    const successBadge = document.createElement('div');
                    successBadge.className = 'alert alert-success border-0 mb-3';
                    successBadge.style.background = 'rgba(16, 185, 129, 0.15)';
                    successBadge.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Phân tích hoàn tất! CFO AI đã tạo báo cáo chuyên nghiệp dựa trên dữ liệu thực tế.';
                    resultBox.insertBefore(successBadge, resultBox.firstChild);

                    // Smooth scroll
                    outputBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    throw new Error(data.message || 'AI không trả về kết quả hợp lệ');
                }
            } catch (err) {
                clearInterval(textInterval);
                spinner.classList.add('d-none');

                console.error('AI Analysis Error:', err);

                resultBox.innerHTML = `
                    <div class="alert alert-danger border-0" style="background: rgba(239, 68, 68, 0.15);">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                            <div class="flex-grow-1">
                                <h6 class="text-danger fw-bold mb-2">Không thể kết nối đến CFO AI</h6>
                                <p class="mb-2 text-slate-300">${err.message || 'Đã xảy ra lỗi khi phân tích dữ liệu.'}</p>
                                <hr style="border-color: rgba(255,255,255,0.1);">
                                <p class="mb-2 small text-slate-400"><strong>Các giải pháp:</strong></p>
                                <ul class="small text-slate-400 mb-0">
                                    <li>Kiểm tra kết nối mạng</li>
                                    <li>Đảm bảo GEMINI_API_KEY đã được cấu hình trong file .env</li>
                                    <li>Thử lại sau vài giây</li>
                                    <li>Liên hệ admin nếu vấn đề vẫn tiếp diễn</li>
                                </ul>
                                <button onclick="location.reload()" class="btn btn-sm btn-outline-danger mt-3">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Tải lại trang
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            } finally {
                // Reset buttons
                document.querySelectorAll('.btn-ai-action').forEach(btn => {
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                    btn.style.transform = 'none';
                });
            }
        }

        // Add CSS animation for spinner
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .spin {
                display: inline-block;
                animation: spin 2s linear infinite;
            }
        `;
        document.head.appendChild(style);
    </script>

    <style>
        /* Skeleton Loader Styles */
        .skeleton-container {
            padding: 10px 0;
        }

        .skeleton-line {
            height: 14px;
            margin-bottom: 12px;
            border-radius: 4px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.04) 25%, rgba(255, 255, 255, 0.1) 50%, rgba(255, 255, 255, 0.04) 75%);
            background-size: 200% 100%;
            animation: loading-skeleton-anim 1.5s infinite;
        }

        @keyframes loading-skeleton-anim {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* Helper styles for AI component typography and containers */
        .text-slate-300 {
            color: ##3b82f6 !important;
        }

        .text-slate-400 {
            color: #94a3b8 !important;
        }

        .text-slate-500 {
            color: #64748b !important;
        }

        .text-slate-700 {
            color: #e2e8f0 !important;
        }

        /* White/light color in dark cards */
        .bg-slate-900 {
            background-color: #0f172a !important;
        }

        .placeholder-slate-500::placeholder {
            color: #64748b !important;
        }

        /* Custom styling for AI markdown results */
        .markdown-body h1,
        .markdown-body h2,
        .markdown-body h3 {
            color: #ffffff;
            font-weight: 800;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 0.5rem;
        }

        .markdown-body h1 {
            font-size: 1.45rem;
        }

        .markdown-body h2 {
            font-size: 1.25rem;
        }

        .markdown-body h3 {
            font-size: 1.1rem;
        }

        .markdown-body p {
            margin-bottom: 1rem;
            color: ##3b82f6;
        }

        .markdown-body strong {
            color: #3b82f6;
            font-weight: 700;
        }

        .markdown-body ul,
        .markdown-body ol {
            margin-bottom: 1.2rem;
            padding-left: 1.5rem;
            color: ##3b82f6;
        }

        .markdown-body li {
            margin-bottom: 0.5rem;
        }

        .markdown-body blockquote {
            border-left: 4px solid #10b981;
            background: rgba(16, 185, 129, 0.08);
            padding: 1rem;
            border-radius: 0 8px 8px 0;
            margin-bottom: 1.2rem;
            font-style: italic;
            color: #a7f3d0;
        }

        .markdown-body table {
            width: 100%;
            margin-bottom: 1.2rem;
            border-collapse: collapse;
        }

        .markdown-body table th,
        .markdown-body table td {
            padding: 10px 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
        }

        .markdown-body table th {
            background: rgba(59, 130, 246, 0.15);
            color: #ffffff;
            font-weight: 700;
        }

        .markdown-body table td {
            color: ##3b82f6;
        }

        .markdown-body table tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.03);
        }

        /* ── Revenue-specific styles ──────────────────────────────────────────── */
        .kpi-card {
            border-radius: 16px;
            padding: 18px 20px;
            min-height: 142px;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.08;
            background: currentColor;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .kpi-card .kpi-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            opacity: 0.75;
        }

        .kpi-card .kpi-value {
            font-size: 1.35rem;
            font-weight: 800;
            margin-top: 6px;
            line-height: 1.2;
        }

        .kpi-card .kpi-sub {
            font-size: 0.8rem;
            opacity: 0.72;
            margin-top: 4px;
        }

        .kpi-card .kpi-icon {
            font-size: 1.7rem;
            position: absolute;
            top: 16px;
            right: 16px;
            opacity: 0.22;
        }

        .kpi-blue {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1d4ed8;
        }

        .kpi-orange {
            background: linear-gradient(135deg, #ffedd5, #fed7aa);
            color: #c2410c;
        }

        .kpi-green {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
        }

        .kpi-red {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }

        .kpi-purple {
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            color: #5b21b6;
        }

        .kpi-gray {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            color: #374151;
        }

        .chart-card {
            border-radius: 16px;
            background: #f9fff9;
            border: 1px solid #d9ebdc;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            padding: 20px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
            border-left: 4px solid #22c55e;
            padding-left: 12px;
            margin-bottom: 12px;
        }

        .revenue-table th {
            background: #eef9ef !important;
            font-size: 0.85rem !important;
            color: #111827 !important;
            font-weight: 700 !important;
            white-space: nowrap;
        }

        .revenue-table td {
            font-size: 0.92rem;
            color: #111827;
        }

        .profit-positive {
            color: #065f46;
            font-weight: 700;
        }

        .profit-negative {
            color: #991b1b;
            font-weight: 700;
        }

        .filter-bar {
            background: #f5fff7;
            border: 1px solid #d8ebda;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
            margin-bottom: 20px;
        }

        .btn-export-csv {
            background: #16a34a;
            color: #fff;
            border: none;
        }

        .btn-export-csv:hover {
            background: #047857;
            color: #fff;
        }

        .btn-print-a4 {
            background: #15803d;
            color: #fff;
            border: none;
        }

        .btn-print-a4:hover {
            background: #166534;
            color: #fff;
        }

        /* Print styles */
        @media print {

            .no-print,
            .filter-bar,
            nav,
            .sidebar {
                display: none !important;
            }

            .kpi-card {
                border: 1px solid #ddd !important;
                background: #fff !important;
                color: #000 !important;
            }

            body {
                background: #fff !important;
            }

            .main-content {
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-content revenue-page">

        {{-- ── Page Header ────────────────────────────────────────────────────── --}}
        <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3 no-print">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-graph-up-arrow text-primary me-2"></i>Báo Cáo Doanh Thu
                </h1>
                <p class="page-subtitle">
                    Phân tích doanh thu & lợi nhuận từ các đơn hàng <strong>Đã giao</strong>
                    &mdash; {{ $startDate->format('d/m/Y') }} đến {{ $endDate->format('d/m/Y') }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <!-- Split Button Group -->
                <div class="btn-group shadow-sm">
                    <button type="button" onclick="printReport()" class="btn btn-primary btn-sm btn-print-a4 px-3">
                        <i class="bi bi-printer me-1"></i>In báo cáo (PDF)
                    </button>
                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        style="min-width: 280px; font-size: 0.9rem;">
                        <li>
                            <h6 class="dropdown-header text-uppercase text-secondary fw-bold">Chọn loại báo cáo xuất ra</h6>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        {{-- 2.1 --}}
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2"
                                href="{{ route('admin.revenue.export', array_merge(request()->all(), ['report_type' => 'executive_summary'])) }}">
                                <i class="bi bi-file-earmark-bar-graph-fill text-primary"></i>
                                <div>
                                    <span class="fw-bold d-block">Báo cáo Tổng quan Tài chính</span>
                                    <small class="text-muted text-wrap d-block">Tóm tắt KPI và xu hướng doanh thu
                                        (.xlsx)</small>
                                </div>
                            </a>
                        </li>

                        {{-- 2.2 --}}
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2"
                                href="{{ route('admin.revenue.export', array_merge(request()->all(), ['report_type' => 'order_detail'])) }}">
                                <i class="bi bi-file-earmark-text-fill text-success"></i>
                                <div>
                                    <span class="fw-bold d-block">Báo cáo Đối soát Chi tiết Đơn hàng</span>
                                    <small class="text-muted text-wrap d-block">Từng đơn hàng, doanh thu thuần, giá vốn
                                        (.xlsx)</small>
                                </div>
                            </a>
                        </li>

                        {{-- 2.3 --}}
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2"
                                href="{{ route('admin.revenue.export', array_merge(request()->all(), ['report_type' => 'product_performance'])) }}">
                                <i class="bi bi-box-seam-fill text-warning"></i>
                                <div>
                                    <span class="fw-bold d-block">Báo cáo Hiệu suất Sản phẩm</span>
                                    <small class="text-muted text-wrap d-block">Hiệu quả sinh lời của từng SKU
                                        (.xlsx)</small>
                                </div>
                            </a>
                        </li>

                        {{-- 2.4 --}}
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2"
                                href="{{ route('admin.revenue.export', array_merge(request()->all(), ['report_type' => 'promotion'])) }}">
                                <i class="bi bi-percent text-danger"></i>
                                <div>
                                    <span class="fw-bold d-block">Báo cáo Hiệu quả Khuyến mãi</span>
                                    <small class="text-muted text-wrap d-block">Phân tích Sale trực tiếp & Voucher (2 tabs
                                        .xlsx)</small>
                                </div>
                            </a>
                        </li>

                        {{-- 2.5 --}}
                        <li>
                            <a class="dropdown-item py-2 d-flex align-items-center gap-2"
                                href="{{ route('admin.revenue.export', array_merge(request()->all(), ['report_type' => 'payment_method'])) }}">
                                <i class="bi bi-wallet2 text-info"></i>
                                <div>
                                    <span class="fw-bold d-block">Báo cáo Dòng tiền & Cổng thanh toán</span>
                                    <small class="text-muted text-wrap d-block">Đối soát dòng tiền thực thu của các cổng
                                        (.xlsx)</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── Flash Message ───────────────────────────────────────────────────── --}}
        @if(session('message'))
            <div class="alert alert-{{ session('message.type') }} alert-dismissible fade show" role="alert">
                {{ session('message.msg') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Anomaly & Variance Warning Alert (Nghiệp vụ 3) --}}
        <div id="ai-anomaly-container" class="mb-4 d-none no-print">
            <!-- populated dynamically via JS -->
        </div>

        {{-- ── Filter Bar ──────────────────────────────────────────────────────── --}}
        <form method="GET" action="{{ route('admin.revenue.index') }}" class="filter-bar no-print">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Khoảng thời gian</label>
                    <select name="date_range" id="date_range" class="form-select form-select-sm">
                        @foreach(['today' => 'Hôm nay', '7days' => '7 ngày qua', '30days' => '30 ngày qua', '3months' => '3 tháng qua', 'this_month' => 'Tháng này', 'last_month' => 'Tháng trước', 'custom' => 'Tuỳ chỉnh'] as $val => $label)
                            <option value="{{ $val }}" {{ request('date_range', '30days') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div id="custom-range" class="col-md-4 gap-2" style="display:none">
                    <div class="col">
                        <label class="form-label fw-bold">Từ ngày</label>
                        <input type="date" name="start_date" class="form-control form-control-sm"
                            value="{{ request('start_date') }}">
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">Đến ngày</label>
                        <input type="date" name="end_date" class="form-control form-control-sm"
                            value="{{ request('end_date') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Danh mục sản phẩm</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">-- Tất cả danh mục --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i>Lọc
                    </button>
                </div>
            </div>
            @if(request('category_id'))
                <div class="mt-2">
                    <span class="badge bg-warning text-dark">
                        <i class="bi bi-info-circle me-1"></i>
                        Khi lọc theo danh mục: Doanh thu thuần = SUM(final_price × qty) cho danh mục này.
                        Giảm giá voucher tổng đơn không được phân bổ.
                    </span>
                </div>
            @endif
        </form>

        {{-- ── AI Executive Summary Block (Nghiệp vụ 1) ────────────────────────── --}}
        <div id="ai-summary-card" class="card mb-4 border-0 shadow-sm overflow-hidden no-print d-none"
            style="border-radius: 16px; background: linear-gradient(135deg, #f4fff6 0%, #eafbf0 100%); border: 1px solid #ccebd2;">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute top-0 end-0 opacity-10"
                    style="width: 150px; height: 150px; transform: translate(30px, -30px); z-index: 1;">
                    <i class="bi bi-file-earmark-bar-graph text-primary" style="font-size: 8rem;"></i>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3 position-relative" style="z-index: 2;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10"
                        style="width: 45px; height: 45px;">
                        <i class="bi bi-magic text-primary fs-4"></i>
                    </div>
                    <div>
                        <h5 class="card-title text-slate-800 mb-0 fw-bold">Tóm tắt Tổng quan từ AI (AI Executive Summary)</h5>
                        <small class="text-slate-500">So sánh hiệu suất tự động với kỳ trước có cùng số ngày</small>
                    </div>
                </div>

                <!-- Skeleton Loader -->
                <div id="ai-summary-skeleton" class="skeleton-container position-relative" style="z-index: 2;">
                    <div class="skeleton-line w-75 mb-2"></div>
                    <div class="skeleton-line w-100 mb-2"></div>
                    <div class="skeleton-line w-50"></div>
                </div>

                <!-- Real Content -->
                <div id="ai-summary-content" class="text-slate-700 markdown-body d-none position-relative"
                    style="z-index: 2; font-size: 0.92rem; line-height: 1.65;"></div>
            </div>
        </div>

        {{-- ── AI Financial Advisor Widget - Enhanced Professional Version ───────────────────────────────── --}}
        <div class="card mb-4 border-0 shadow-sm overflow-hidden no-print"
            style="border-radius: 20px; background: linear-gradient(135deg, #f4fff6 0%, #eafbf0 100%); border: 1px solid #ccebd2; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);">
            <div class="card-body p-4 p-md-5 position-relative">
                {{-- Background Decoration --}}
                <div class="position-absolute top-0 end-0 opacity-10" style="width: 300px; height: 300px;">
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#3B82F6"
                            d="M47.1,-57.6C59.9,-45.7,68.3,-29.1,71.4,-11.5C74.5,6.1,72.3,24.7,63.4,39.9C54.5,55.1,38.9,66.9,21.7,72.5C4.5,78.1,-14.3,77.5,-31.7,71.1C-49.1,64.7,-65.1,52.5,-73.4,36.4C-81.7,20.3,-82.3,0.3,-77.8,-17.9C-73.3,-36.1,-63.7,-52.5,-50.1,-64.2C-36.5,-75.9,-18.3,-82.9,-0.5,-82.3C17.2,-81.7,34.4,-69.5,47.1,-57.6Z"
                            transform="translate(100 100)" />
                    </svg>
                </div>

                {{-- Header --}}
                <div class="d-flex align-items-center gap-4 mb-4 position-relative">
                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                        style="width: 70px; height: 70px; background: linear-gradient(135deg, #3b82f6, #10b981); box-shadow: 0 8px 24px rgba(59, 130, 246, 0.4);">
                        <i class="bi bi-robot fs-1 text-white"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <h4 class="card-title text-slate-800 mb-0 fw-black">CFO AI Assistant</h4>
                            <span class="badge px-3 py-1"
                                style="background: linear-gradient(135deg, #10b981, #059669); font-size: 0.7rem; letter-spacing: 0.5px; animation: pulse 2s infinite; color: #fff;">
                                <i class="bi bi-circle-fill me-1"
                                    style="font-size: 0.5rem; animation: blink 2s infinite;"></i>ONLINE 24/7
                            </span>
                        </div>
                        <p class="card-text text-slate-600 mb-0 fs-6">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Phân tích tài chính chuyên nghiệp với AI · Powered by Gemini 2.5 Flash
                        </p>
                    </div>
                </div>

                {{-- Feature Overview --}}
                <div class="alert alert-info border-0 mb-4"
                    style="background: rgba(59, 130, 246, 0.08); border-left: 4px solid #3b82f6 !important; color: #334155;">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
                        <div class="flex-grow-1 text-slate-700 small">
                            <strong>AI có thể làm gì?</strong> Phân tích sâu về doanh thu, lợi nhuận, hiệu quả khuyến mãi,
                            đề xuất chiến lược tăng trưởng dựa trên dữ liệu thực tế của shop.
                        </div>
                    </div>
                </div>

                {{-- AI Action Buttons --}}
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <button type="button" onclick="runAiAnalysis('general', this)"
                            class="btn btn-ai-action w-100 h-100 text-start p-3 border-0 position-relative overflow-hidden"
                            style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.05)); border: 2px solid rgba(59, 130, 246, 0.3) !important; border-radius: 12px; transition: all 0.3s;">
                            <div class="position-absolute top-0 end-0 opacity-20" style="font-size: 3rem;">❤️</div>
                            <i class="bi bi-heart-pulse-fill text-primary fs-3 mb-2 d-block"></i>
                            <h6 class="text-white fw-bold mb-1">Sức Khỏe Tài Chính</h6>
                            <small class="text-slate-400 d-block" style="font-size: 0.75rem;">Đánh giá tổng quan KPIs & xu
                                hướng</small>
                        </button>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <button type="button" onclick="runAiAnalysis('profit', this)"
                            class="btn btn-ai-action w-100 h-100 text-start p-3 border-0 position-relative overflow-hidden"
                            style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.05)); border: 2px solid rgba(16, 185, 129, 0.3) !important; border-radius: 12px; transition: all 0.3s;">
                            <div class="position-absolute top-0 end-0 opacity-20" style="font-size: 3rem;">📈</div>
                            <i class="bi bi-graph-up-arrow text-success fs-3 mb-2 d-block"></i>
                            <h6 class="text-white fw-bold mb-1">Tối Ưu Lợi Nhuận</h6>
                            <small class="text-slate-400 d-block" style="font-size: 0.75rem;">Phân tích COGS & dòng sản
                                phẩm</small>
                        </button>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <button type="button" onclick="runAiAnalysis('discount', this)"
                            class="btn btn-ai-action w-100 h-100 text-start p-3 border-0 position-relative overflow-hidden"
                            style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.05)); border: 2px solid rgba(245, 158, 11, 0.3) !important; border-radius: 12px; transition: all 0.3s;">
                            <div class="position-absolute top-0 end-0 opacity-20" style="font-size: 3rem;">🏷️</div>
                            <i class="bi bi-percent text-warning fs-3 mb-2 d-block"></i>
                            <h6 class="text-white fw-bold mb-1">Hiệu Quả Khuyến Mãi</h6>
                            <small class="text-slate-400 d-block" style="font-size: 0.75rem;">ROI giảm giá & voucher</small>
                        </button>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <button type="button" onclick="runAiAnalysis('growth', this)"
                            class="btn btn-ai-action w-100 h-100 text-start p-3 border-0 position-relative overflow-hidden"
                            style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(139, 92, 246, 0.05)); border: 2px solid rgba(139, 92, 246, 0.3) !important; border-radius: 12px; transition: all 0.3s;">
                            <div class="position-absolute top-0 end-0 opacity-20" style="font-size: 3rem;">⚡</div>
                            <i class="bi bi-lightning-charge-fill text-purple fs-3 mb-2 d-block"></i>
                            <h6 class="text-white fw-bold mb-1">Chiến Lược Tăng Trưởng</h6>
                            <small class="text-slate-400 d-block" style="font-size: 0.75rem;">Hành động tối ưu AOV & dòng
                                tiền</small>
                        </button>
                    </div>
                </div>

                {{-- Natural Language Query (NLQ) (Nghiệp vụ 2) --}}
                <div class="mb-3 p-4 rounded-3"
                    style="background: rgba(255, 255, 255, 0.7); border: 1px solid rgba(148, 163, 184, 0.2) !important;">
                    <label class="form-label text-slate-800 fw-bold mb-2 small"><i
                            class="bi bi-chat-left-dots-fill text-primary me-2"></i>Hỏi đáp dữ liệu doanh thu bằng ngôn ngữ
                        tự nhiên</label>

                    {{-- Quick Suggestion Chips --}}
                    <div class="d-flex flex-wrap gap-2 mb-3" id="nlq-suggestion-chips">
                        <span class="badge rounded-pill px-3 py-2 nlq-chip" onclick="useNlqSuggestion(this)"
                            style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); color: #93c5fd; cursor: pointer; font-size: 0.78rem;">
                            <i class="bi bi-lightning-charge me-1"></i>Top 5 sản phẩm doanh thu cao nhất tháng này?
                        </span>
                        <span class="badge rounded-pill px-3 py-2 nlq-chip" onclick="useNlqSuggestion(this)"
                            style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7; cursor: pointer; font-size: 0.78rem;">
                            <i class="bi bi-graph-up me-1"></i>Tổng doanh thu thuần 7 ngày qua là bao nhiêu?
                        </span>
                        <span class="badge rounded-pill px-3 py-2 nlq-chip" onclick="useNlqSuggestion(this)"
                            style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #fcd34d; cursor: pointer; font-size: 0.78rem;">
                            <i class="bi bi-x-circle me-1"></i>Đơn hàng bị hủy có lý do gì phổ biến nhất?
                        </span>
                        <span class="badge rounded-pill px-3 py-2 nlq-chip" onclick="useNlqSuggestion(this)"
                            style="background: rgba(139, 92, 246, 0.15); border: 1px solid rgba(139, 92, 246, 0.3); color: #c4b5fd; cursor: pointer; font-size: 0.78rem;">
                            <i class="bi bi-wallet2 me-1"></i>Phương thức thanh toán nào được dùng nhiều nhất?
                        </span>
                        <span class="badge rounded-pill px-3 py-2 nlq-chip" onclick="useNlqSuggestion(this)"
                            style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; cursor: pointer; font-size: 0.78rem;">
                            <i class="bi bi-box-seam me-1"></i>Sản phẩm nào có tồn kho thấp nhất hiện tại?
                        </span>
                    </div>

                    <form id="ai-nlq-form" onsubmit="submitAiNlq(event)">
                        <div class="input-group">
                            <textarea id="ai-nlq-input" rows="2"
                                class="form-control border-0 text-white placeholder-slate-500"
                                style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 8px 0 0 8px; font-size: 0.88rem; resize: none;"
                                placeholder="Ví dụ: Tháng này sản phẩm nào có doanh thu cao nhất nhưng bị hủy nhiều nhất?"
                                maxlength="500" oninput="updateNlqCounter(this)"></textarea>
                            <button class="btn btn-primary px-4 fw-bold align-self-stretch" type="submit"
                                id="nlq-submit-btn"
                                style="border-radius: 0 8px 8px 0; background: linear-gradient(135deg, #3b82f6, #2563eb);">
                                <i class="bi bi-send-fill me-1"></i>Hỏi AI
                            </button>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-slate-500"><i class="bi bi-info-circle me-1"></i>Nhấn Enter để gửi,
                                Shift+Enter để xuống dòng</small>
                            <small id="nlq-char-counter" class="text-slate-500">0 / 500</small>
                        </div>
                    </form>
                </div>

                {{-- Analysis Output --}}
                <div id="ai-analysis-output" class="rounded-4 border d-none"
                    style="background: rgba(255, 255, 255, 0.95); border-color: rgba(59, 130, 246, 0.2) !important; max-height: 650px; overflow-y: auto;">
                    {{-- Loading Spinner --}}
                    <div id="ai-analysis-spinner"
                        class="d-flex flex-column align-items-center justify-content-center py-5 text-center">
                        <div class="spinner-border text-primary mb-3" role="status"
                            style="width: 3rem; height: 3rem; border-width: 0.3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div id="ai-analysis-loading-text" class="text-slate-600 fw-medium">
                            <i class="bi bi-cpu me-2"></i>AI đang phân tích dữ liệu doanh thu...
                        </div>
                        <div class="mt-2">
                            <span class="spinner-grow spinner-grow-sm text-primary me-1"></span>
                            <span class="spinner-grow spinner-grow-sm text-success me-1"
                                style="animation-delay: 0.2s"></span>
                            <span class="spinner-grow spinner-grow-sm text-warning" style="animation-delay: 0.4s"></span>
                        </div>
                    </div>

                    {{-- Result Header (shown after response) --}}
                    <div id="ai-result-header" class="d-none px-4 pt-3 pb-2 border-bottom"
                        style="border-color: rgba(255,255,255,0.07) !important;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="text-slate-700 small fw-semibold">Kết quả phân tích từ AI</span>
                                <span id="ai-row-count-badge" class="badge bg-secondary d-none"
                                    style="font-size: 0.7rem;"></span>
                            </div>
                            <div class="d-flex gap-2">
                                <button onclick="toggleSqlExplanation()" id="sql-explain-btn" class="btn btn-sm d-none"
                                    style="background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); color: #93c5fd; font-size: 0.72rem;">
                                    <i class="bi bi-code-slash me-1"></i>Xem giải thích truy vấn
                                </button>
                                <button onclick="clearNlqResult()" class="btn btn-sm"
                                    style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; font-size: 0.72rem;">
                                    <i class="bi bi-x-circle me-1"></i>Đóng
                                </button>
                            </div>
                        </div>
                        {{-- SQL Explanation dropdown --}}
                        <div id="sql-explanation-box" class="d-none mt-2 p-2 rounded"
                            style="background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.06);">
                            <small class="text-slate-400"><i class="bi bi-info-circle text-info me-1"></i><span
                                    id="sql-explanation-text"></span></small>
                        </div>
                    </div>

                    {{-- Result Container --}}
                    <div id="ai-analysis-result" class="p-4 text-slate-700 markdown-body"
                        style="line-height: 1.75; font-size: 0.92rem;">
                        {{-- AI response will be rendered here --}}
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Enhanced Button Hover Effects */
            .btn-ai-action:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 24px rgba(59, 130, 246, 0.3) !important;
                border-color: rgba(59, 130, 246, 0.6) !important;
            }

            .btn-ai-action:active {
                transform: translateY(-2px);
            }

            .btn-ai-action:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none !important;
            }

            /* Pulse Animation */
            @keyframes pulse {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.7;
                }
            }

            /* Blink Animation for Online Indicator */
            @keyframes blink {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.3;
                }
            }

            /* Scrollbar Styling */
            #ai-analysis-output::-webkit-scrollbar {
                width: 8px;
            }

            #ai-analysis-output::-webkit-scrollbar-track {
                background: rgba(51, 65, 85, 0.3);
                border-radius: 10px;
            }

            #ai-analysis-output::-webkit-scrollbar-thumb {
                background: linear-gradient(135deg, #3b82f6, #10b981);
                border-radius: 10px;
            }

            #ai-analysis-output::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(135deg, #2563eb, #059669);
            }
        </style>

        {{-- ── KPI Cards ───────────────────────────────────────────────────────── --}}
        <div class="row g-3 mb-4">
            {{-- Doanh thu thuần --}}
            <div class="col-6 col-lg-4 col-xl-2-4">
                <div class="kpi-card kpi-blue h-100">
                    <i class="bi bi-currency-dollar kpi-icon"></i>
                    <div class="kpi-label">Doanh thu thuần</div>
                    <div class="kpi-value">{{ number_format($stats['netRevenue'], 0, ',', '.') }}₫</div>
                    <div class="kpi-sub">{{ $stats['orderCount'] }} đơn thành công</div>
                </div>
            </div>
            {{-- Giá vốn --}}
            <div class="col-6 col-lg-4 col-xl-2-4">
                <div class="kpi-card kpi-orange h-100">
                    <i class="bi bi-box-seam kpi-icon"></i>
                    <div class="kpi-label">Giá vốn hàng bán</div>
                    <div class="kpi-value">{{ number_format($stats['cogs'], 0, ',', '.') }}₫</div>
                    <div class="kpi-sub">Chi phí nhập hàng</div>
                </div>
            </div>
            {{-- Lợi nhuận gộp --}}
            <div class="col-6 col-lg-4 col-xl-2-4">
                <div class="kpi-card {{ $stats['grossProfit'] >= 0 ? 'kpi-green' : 'kpi-red' }} h-100">
                    <i class="bi bi-graph-up kpi-icon"></i>
                    <div class="kpi-label">Lợi nhuận gộp</div>
                    <div class="kpi-value {{ $stats['grossProfit'] >= 0 ? 'profit-positive' : 'profit-negative' }}">
                        {{ ($stats['grossProfit'] >= 0 ? '+' : '') . number_format($stats['grossProfit'], 0, ',', '.') }}₫
                    </div>
                    <div class="kpi-sub">Sau giá vốn</div>
                </div>
            </div>
            {{-- Biên LN --}}
            <div class="col-6 col-lg-4 col-xl-2-4">
                <div class="kpi-card kpi-purple h-100">
                    <i class="bi bi-percent kpi-icon"></i>
                    <div class="kpi-label">Biên lợi nhuận</div>
                    <div class="kpi-value">{{ $stats['profitMargin'] }}%</div>
                    <div class="kpi-sub">Trên doanh thu thuần</div>
                </div>
            </div>
            {{-- AOV --}}
            <div class="col-6 col-lg-4 col-xl-2-4">
                <div class="kpi-card kpi-gray h-100">
                    <i class="bi bi-cart-check kpi-icon"></i>
                    <div class="kpi-label">Giá trị đơn TB</div>
                    <div class="kpi-value">{{ number_format($stats['aov'], 0, ',', '.') }}₫</div>
                    <div class="kpi-sub">Avg Order Value</div>
                </div>
            </div>
        </div>

        {{-- Promotion breakdown row --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold">Doanh thu gộp</div>
                        <div class="fw-bold fs-6">{{ number_format($stats['grossRevenue'], 0, ',', '.') }}₫</div>
                    </div>
                    <i class="bi bi-bar-chart-fill text-primary fs-2 opacity-25"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold">Giảm giá SP</div>
                        <div class="fw-bold fs-6 text-danger">-{{ number_format($stats['productDiscount'], 0, ',', '.') }}₫
                        </div>
                    </div>
                    <i class="bi bi-tag-fill text-warning fs-2 opacity-25"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold">Giảm giá Voucher</div>
                        <div class="fw-bold fs-6 text-danger">-{{ number_format($stats['orderDiscount'], 0, ',', '.') }}₫
                        </div>
                    </div>
                    <i class="bi bi-ticket-perforated-fill text-info fs-2 opacity-25"></i>
                </div>
            </div>
        </div>

        {{-- ── Charts ──────────────────────────────────────────────────────────── --}}
        <div class="row g-4 mb-4">
            {{-- Line Chart --}}
            <div class="col-lg-8">
                <div class="chart-card position-relative">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0">📈 Xu Hướng Doanh Thu & Lợi Nhuận</div>
                        <div class="btn-group btn-group-sm no-print">
                            <button type="button" class="btn btn-outline-primary active" id="btn-chart-actual"
                                onclick="showActualChart()">Thực tế</button>
                            <button type="button" class="btn btn-outline-primary" id="btn-chart-forecast-7"
                                onclick="showForecastChart(7)">Dự báo 7 ngày</button>
                            <button type="button" class="btn btn-outline-primary" id="btn-chart-forecast-30"
                                onclick="showForecastChart(30)">Dự báo 30 ngày</button>
                        </div>
                    </div>
                    <div style="height: 300px; position: relative;">
                        <canvas id="lineChart"></canvas>
                        <!-- Loading Spinner overlay for forecasting -->
                        <div id="forecast-loading"
                            class="position-absolute top-50 start-50 translate-middle d-none text-center bg-white bg-opacity-95 p-3 rounded shadow"
                            style="z-index: 10; border: 1px solid #e2e8f0; width: 220px;">
                            <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                            <div class="small text-secondary fw-semibold">AI đang tính toán dự báo...</div>
                        </div>
                    </div>
                    <!-- Forecast Insights Container -->
                    <div id="forecast-insights" class="mt-3 p-3 rounded border d-none"
                        style="background: rgba(59, 130, 246, 0.05); border-color: rgba(59, 130, 246, 0.15) !important;">
                        <h6 class="fw-bold text-primary mb-2"><i class="bi bi-magic me-2"></i>Nhận định & Khuyến nghị từ AI
                        </h6>
                        <div id="forecast-insights-content" class="small text-slate-700 markdown-body"
                            style="line-height: 1.5;"></div>
                    </div>
                </div>
            </div>
            {{-- Pie Chart --}}
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="section-title">💳 Cơ Cấu Thanh Toán</div>
                    <div style="height: 300px;">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Product Performance Table ───────────────────────────────────────── --}}
        <div class="chart-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title mb-0">🏆 Hiệu Suất & Lợi Nhuận Sản Phẩm</div>
                <span class="badge bg-primary">Top {{ count($productPerformance) }} sản phẩm</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover revenue-table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th class="text-end">SL bán</th>
                            <th class="text-end">Doanh thu thuần</th>
                            <th class="text-end">Giá vốn</th>
                            <th class="text-end">Lợi nhuận gộp</th>
                            <th class="text-end">Biên LN</th>
                            <th class="text-end">Tồn kho</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productPerformance as $i => $prod)
                            <tr>
                                <td class="text-muted">{{ $i + 1 }}</td>
                                <td><span class="badge bg-secondary">#{{ $prod->product_id }}</span></td>
                                <td class="fw-semibold">{{ $prod->product_name }}</td>
                                <td class="text-end">{{ number_format($prod->sold_qty) }}</td>
                                <td class="text-end fw-bold">{{ number_format($prod->net_revenue, 0, ',', '.') }}₫</td>
                                <td class="text-end text-muted">{{ number_format($prod->total_cost, 0, ',', '.') }}₫</td>
                                <td class="text-end">
                                    <span class="{{ $prod->gross_profit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                                        {{ ($prod->gross_profit >= 0 ? '+' : '') . number_format($prod->gross_profit, 0, ',', '.') }}₫
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span
                                        class="badge {{ $prod->profit_margin >= 20 ? 'bg-success' : ($prod->profit_margin >= 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $prod->profit_margin }}%
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span
                                        class="{{ $prod->stock_qty <= 0 ? 'text-danger' : ($prod->stock_qty <= 10 ? 'text-warning' : 'text-success') }} fw-semibold">
                                        {{ $prod->stock_qty }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Không có dữ liệu trong khoảng thời gian này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Discount Analysis Table ─────────────────────────────────────────── --}}
        @if($discountAnalysis->count() > 0)
            <div class="chart-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="section-title mb-0">🏷️ Phân Tích Hiệu Quả Giảm Giá Sản Phẩm</div>
                    <span class="badge bg-warning text-dark">{{ $discountAnalysis->count() }} sản phẩm đang sale</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover revenue-table align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mã SP</th>
                                <th>Tên sản phẩm</th>
                                <th class="text-end">Giá nhập</th>
                                <th class="text-end">Giá niêm yết</th>
                                <th class="text-end">Giá sale</th>
                                <th class="text-end">SL bán (sale)</th>
                                <th class="text-end">Tổng đã giảm</th>
                                <th class="text-end">Lợi nhuận thực tế</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($discountAnalysis as $i => $item)
                                <tr>
                                    <td class="text-muted">{{ $i + 1 }}</td>
                                    <td><span class="badge bg-secondary">#{{ $item->product_id }}</span></td>
                                    <td class="fw-semibold">{{ $item->product_name }}</td>
                                    <td class="text-end text-muted">{{ number_format($item->current_cost, 0, ',', '.') }}₫</td>
                                    <td class="text-end">{{ number_format($item->current_price_buy, 0, ',', '.') }}₫</td>
                                    <td class="text-end text-danger fw-bold">
                                        {{ number_format($item->current_price_sale, 0, ',', '.') }}₫
                                    </td>
                                    <td class="text-end">{{ number_format($item->sold_qty) }}</td>
                                    <td class="text-end text-warning fw-bold">
                                        -{{ number_format($item->total_discount_given, 0, ',', '.') }}₫</td>
                                    <td class="text-end">
                                        <span class="{{ $item->actual_profit >= 0 ? 'profit-positive' : 'profit-negative' }}">
                                            {{ ($item->actual_profit >= 0 ? '+' : '') . number_format($item->actual_profit, 0, ',', '.') }}₫
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Print footer --}}
        <div class="d-none d-print-block text-center mt-4 text-muted small">
            <p>Báo cáo doanh thu — Xuất ngày {{ now()->format('d/m/Y H:i') }} | Chỉ tính đơn hàng có trạng thái Đã giao</p>
        </div>

    </div>

    <style>
        .revenue-page {
            background: linear-gradient(135deg, #f6fff7 0%, #ebf8ee 100%);
            color: #111827;
        }

        .revenue-page .page-title,
        .revenue-page .page-subtitle,
        .revenue-page .form-label,
        .revenue-page .kpi-label,
        .revenue-page .kpi-sub,
        .revenue-page .kpi-value,
        .revenue-page .section-title,
        .revenue-page .text-slate-700,
        .revenue-page .text-slate-800,
        .revenue-page .text-slate-600,
        .revenue-page .text-muted {
            color: #111827 !important;
        }

        /* Fix 5-column grid for KPI cards */
        @media (min-width: 1200px) {
            .col-xl-2-4 {
                flex: 0 0 auto;
                width: 20%;
            }
        }
    </style>
@endsection