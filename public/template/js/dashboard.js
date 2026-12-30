/* 
========================================================================
   SIPANDU ADMIN INTERFACE
   DASHBOARD CORE JAVASCRIPT MODULE
========================================================================
*/

if (!window.sipanduNavbarInteractionsInitialized) {
    window.sipanduNavbarInteractionsInitialized = true;

    let sidebarOverlay = document.querySelector('.sidebar-overlay');
    if (!sidebarOverlay) {
        sidebarOverlay = document.createElement('div');
        sidebarOverlay.className = 'sidebar-overlay';
        document.body.appendChild(sidebarOverlay);
    }

    const closeMobileSidebar = () => {
        const sidebar = document.querySelector('.sidebar-wrapper');
        const toggleButton = document.querySelector('.sidebar-toggle-btn');

        if (sidebar) {
            sidebar.classList.remove('show');
        }

        document.body.classList.remove('sidebar-open');
        sidebarOverlay.classList.remove('show');
        toggleButton?.setAttribute('aria-expanded', 'false');
    };

    const desktopViewport = window.matchMedia('(min-width: 992px)');
    window.addEventListener('resize', () => {
        if (desktopViewport.matches) {
            closeMobileSidebar();
        }
    });

    const supportsFullscreen = () => (
        typeof document.documentElement.requestFullscreen === 'function'
        && typeof document.exitFullscreen === 'function'
    );

    const updateFullscreenButton = () => {
        const fullscreenButton = document.querySelector('#btn-fullscreen');
        if (!fullscreenButton) {
            return;
        }

        if (!supportsFullscreen()) {
            fullscreenButton.hidden = true;
            fullscreenButton.disabled = true;
            return;
        }

        fullscreenButton.hidden = false;
        fullscreenButton.disabled = false;
        const isFullscreen = Boolean(document.fullscreenElement);
        const icon = fullscreenButton.querySelector('i');
        if (icon) {
            icon.className = isFullscreen ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
        }

        fullscreenButton.setAttribute('aria-pressed', String(isFullscreen));
        fullscreenButton.setAttribute('aria-label', isFullscreen ? 'Keluar dari layar penuh' : 'Tampilkan layar penuh');
    };

    updateFullscreenButton();

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        const mobileToggleButton = event.target.closest('.sidebar-toggle-btn');
        if (mobileToggleButton) {
            const sidebar = document.querySelector('.sidebar-wrapper');
            if (!sidebar) {
                return;
            }

            const isOpen = sidebar.classList.toggle('show');
            document.body.classList.toggle('sidebar-open', isOpen);
            sidebarOverlay.classList.toggle('show', isOpen);
            mobileToggleButton.setAttribute('aria-expanded', String(isOpen));
            return;
        }

        if (event.target.closest('.sidebar-overlay')) {
            closeMobileSidebar();
            return;
        }

        const desktopToggleButton = event.target.closest('#desktop-sidebar-toggle');
        if (desktopToggleButton) {
            const isMinimized = document.body.classList.toggle('sidebar-minimized');
            const icon = desktopToggleButton.querySelector('i');
            if (icon) {
                icon.className = isMinimized ? 'bi bi-chevron-bar-right' : 'bi bi-chevron-bar-left';
            }

            desktopToggleButton.setAttribute('aria-expanded', String(!isMinimized));
            desktopToggleButton.setAttribute('aria-label', isMinimized ? 'Perbesar Sidebar' : 'Kecilkan Sidebar');

            setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 300);
            return;
        }

        const fullscreenButton = event.target.closest('#btn-fullscreen');
        if (!fullscreenButton) {
            return;
        }

        if (!supportsFullscreen()) {
            fullscreenButton.hidden = true;
            fullscreenButton.disabled = true;
            return;
        }

        const fullscreenRequest = document.fullscreenElement
            ? document.exitFullscreen()
            : document.documentElement.requestFullscreen();

        fullscreenRequest.catch((error) => {
            console.error(`Unable to toggle fullscreen mode: ${error.message}`);
        });
    });

    document.addEventListener('livewire:navigated', closeMobileSidebar);
    document.addEventListener('livewire:navigated', updateFullscreenButton);
    document.addEventListener('fullscreenchange', updateFullscreenButton);
}

document.addEventListener('livewire:navigated', function () {
    // -----------------------------------------------------------------
    // 2. Revenue Chart (Vertical Bar Chart - Income vs Expenses)
    // -----------------------------------------------------------------
    const revenueChartEl = document.querySelector('#revenue-chart');
    if (revenueChartEl) {
        const revenueChartOptions = {
            series: [
                {
                    name: 'Income',
                    data: [44, 55, 41, 67, 52, 70, 61, 85]
                },
                {
                    name: 'Expenses',
                    data: [23, 33, 30, 48, 34, 45, 40, 45]
                }
            ],
            chart: {
                type: 'bar',
                height: 220,
                stacked: false,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                },
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            colors: ['#072F1F', '#B4F105'], // Dark Green (Income), Lime Green (Expenses)
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '48%',
                    borderRadius: 0
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            legend: {
                show: false // Custom legends are drawn statically in HTML to match reference layout
            },
            grid: {
                borderColor: '#E9EFEF',
                strokeDashArray: 4,
                yaxis: {
                    lines: {
                        show: true
                    }
                },
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                padding: {
                    top: 0,
                    right: 0,
                    bottom: 0,
                    left: 0
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                labels: {
                    style: {
                        colors: '#6C7E75',
                        fontSize: '11px',
                        fontWeight: 500
                    }
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    show: false // Hides absolute numbers to match simplified reference chart style
                }
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "$ " + val + ".000";
                    }
                },
                theme: 'dark'
            }
        };

        const revenueChart = new ApexCharts(revenueChartEl, revenueChartOptions);
        revenueChart.render();
    }

    // -----------------------------------------------------------------
    // 3. Total View Performance Chart (Donut Chart)
    // -----------------------------------------------------------------
    const viewsChartEl = document.querySelector('#views-chart');
    if (viewsChartEl) {
        const viewsChartOptions = {
            series: [68, 23, 16], // View Count (68%), Percentage (23%), Sales (16%)
            chart: {
                type: 'donut',
                height: 250,
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            labels: ['View Count', 'Percentage', 'Sales'],
            colors: ['#B4F105', '#051C12', '#F97316'], // Lime, Forest Dark, Orange
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                }
            },
            legend: {
                show: false // Custom HTML legend used below the chart
            },
            dataLabels: {
                enabled: false
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        background: 'transparent',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '12px',
                                fontWeight: 500,
                                color: '#6C7E75',
                                offsetY: -8
                            },
                            value: {
                                show: true,
                                fontSize: '26px',
                                fontWeight: 800,
                                color: '#0B130F',
                                offsetY: 8,
                                formatter: function (val) {
                                    return val + "%";
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total Count',
                                fontSize: '11px',
                                fontWeight: 500,
                                color: '#6C7E75',
                                formatter: function (w) {
                                    return '565K';
                                }
                            }
                        }
                    }
                }
            },
            tooltip: {
                theme: 'dark'
            }
        };

        const viewsChart = new ApexCharts(viewsChartEl, viewsChartOptions);
        viewsChart.render();
    }

    // -----------------------------------------------------------------
    // 4. Sparkline Charts (Net Income & Total Return)
    // -----------------------------------------------------------------
    const incomeSparkOptions = {
        series: [{
            name: 'Net Income',
            data: [45, 51, 46, 58, 50, 62, 55, 72, 65, 79, 70, 85]
        }],
        chart: {
            type: 'area',
            height: 45,
            sparkline: {
                enabled: true
            },
            fontFamily: 'Plus Jakarta Sans, sans-serif'
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            opacity: 0.1,
            type: 'solid'
        },
        colors: ['#22C55E'], // Green color matching trend-up
        tooltip: {
            fixed: {
                enabled: false
            },
            x: {
                show: false
            },
            y: {
                title: {
                    formatter: function (seriesName) {
                        return '';
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };

    const returnSparkOptions = {
        series: [{
            name: 'Total Return',
            data: [50, 48, 55, 45, 40, 38, 42, 35, 30, 28, 32, 24]
        }],
        chart: {
            type: 'area',
            height: 45,
            sparkline: {
                enabled: true
            },
            fontFamily: 'Plus Jakarta Sans, sans-serif'
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            opacity: 0.1,
            type: 'solid'
        },
        colors: ['#EF4444'], // Red color matching trend-down
        tooltip: {
            fixed: {
                enabled: false
            },
            x: {
                show: false
            },
            y: {
                title: {
                    formatter: function (seriesName) {
                        return '';
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };

    const incomeSparkEl = document.querySelector('#income-sparkline');
    if (incomeSparkEl) {
        const incomeSpark = new ApexCharts(incomeSparkEl, incomeSparkOptions);
        incomeSpark.render();
    }

    const returnSparkEl = document.querySelector('#return-sparkline');
    if (returnSparkEl) {
        const returnSpark = new ApexCharts(returnSparkEl, returnSparkOptions);
        returnSpark.render();
    }

    // -----------------------------------------------------------------
    // 5. Flatpickr Date Range Picker Initialization
    // -----------------------------------------------------------------
    const datePickerTrigger = document.querySelector('#date-picker-trigger');
    const selectedRangeText = document.querySelector('#selected-date-range');
    
    if (datePickerTrigger && selectedRangeText) {
        flatpickr(datePickerTrigger, {
            mode: 'range',
            dateFormat: 'Y-m-d',
            defaultDate: ['2026-01-12', '2026-01-23'],
            onValueUpdate: function (selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const startStr = instance.formatDate(selectedDates[0], 'F j, Y');
                    const endStr = instance.formatDate(selectedDates[1], 'F j, Y');
                    selectedRangeText.textContent = `${startStr} - ${endStr}`;
                } else if (selectedDates.length === 1) {
                    const startStr = instance.formatDate(selectedDates[0], 'F j, Y');
                    selectedRangeText.textContent = startStr;
                }
            }
        });
    }

});
