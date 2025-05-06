<template>
    <div class="main-card mb-3 card">
        <div class="card-header">
            <h5 class="card-title">Facilitator Distribution</h5>
        </div>
        <div class="card-body">
            <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <BarChat v-if="!loading" :chartdata="chartdata" :options="chatoptions" :key="chatComponentKey" />
            </div>
        </div>
    </div>
</template>

<script>
import BarChat from '../../Charts/chart';
import VueElementLoading from "vue-element-loading";
import { ToggleButton } from 'vue-js-toggle-button';

export default {
    components: {
        BarChat,
        VueElementLoading,
        ToggleButton
    },
    data: () => ({
        chatComponentKey: 0,
        loading: false,
        chatoptions: {
            layout: {
                padding: {
                    left: 0,
                    right: 8,
                    top: 0,
                    bottom: 0,
                },
            },
            scales: {
                yAxes: [{
                    ticks: {
                        display: true,
                        beginAtZero: true,
                    },
                    gridLines: {
                        display: true,
                    },
                }],
                xAxes: [{
                    ticks: {
                        display: true,
                    },
                    gridLines: {
                        display: true,
                    },
                }],
            },
            legend: {
                display: true,
            },
            responsive: true,
            maintainAspectRatio: true,
        },
        chartdata: {
            labels: [],
            datasets: []
        },
    }),

    methods: {
        getAnalyticData() {
            this.loading = true;
            axios
                .post(route("ame.analytics.distribution_analysis.facilitator_chart_data"))
                .then((res) => {
                    if (res.data.status) {
                        const { LGA, categories, series } = res.data.data;

                        this.chartdata.labels = LGA;

                        this.chartdata.datasets = categories.map((category, index) => ({
                            label: category,
                            backgroundColor: this.getColor(index, 0.32),
                            borderColor: this.getColor(index, 1),
                            borderWidth: 1,
                            hoverBackgroundColor: this.getColor(index + 1, 0.23),
                            hoverBorderColor: this.getColor(index + 2, 0.99),
                            borderCapStyle: "round",
                            data: series[category]
                        }));

                        this.chatComponentKey += 1;
                    } else {
                        console.error("Error in response:", res.data.message);
                    }
                })
                .catch((err) => {
                    console.error("Request failed:", err);
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        getColor(index, opacity) {
            const colors = [
                "RGBA(37, 0, 191, OPACITY)",
                "RGBA(0, 254, 0, OPACITY)",
                "RGBA(220, 66, 150, OPACITY)",
                "RGBA(255, 165, 0, OPACITY)",
            ];
            const color = colors[index % colors.length].replace("OPACITY", opacity);
            return color;
        }
    },

    mounted() {
        this.getAnalyticData();
    }
};
</script>

<style>
#chart-select {
    width: 38% !important;
    margin-left: 20%;
    display: inline;
}
</style>