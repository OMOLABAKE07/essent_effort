<template>
    <div class="main-card mb-3 card">
        <div class="card-body">
            <div class="d-flex">
                <h5 class="card-title">Enrollment/Graduation Distribution</h5>
                <div class="input-group mb-3 col-4">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="inputGroupSelect01">Centre</label>
                    </div>
                    <select class="custom-select" v-model="filters.type" @change="getChatData()">
                        <option value="lga">L.G.A</option>
                        <option value="skil_area">SKILLS AREA</option>
                    </select>
                </div>
            </div>
            <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0 chart-container">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <BarChat v-if="!loading" :chartdata="chartdata" :options="chatoptions" />
            </div>
        </div>
    </div>
</template>

<script>
import BarChat from "../../Charts/chart";
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        BarChat,
        VueElementLoading,
    },
    data() {
        return {
            filters: { type: "lga" },
            loading: false,
            chatComponentKey: 0,
            chartdata: {
                labels: [],
                datasets: [
                    {
                        label: 'Enrolled',
                        backgroundColor: "RGBA(37,0,191,0.32)",
                        borderColor: "RGBA(37,0,191,1)",
                        borderWidth: 1,
                        hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                        hoverBorderColor: "RGBA(0,255,0,0.99)",
                        data: [],
                    },
                    {
                        label: 'Graduated',
                        backgroundColor: "RGBA(37,0,191,0.32)",
                        borderColor: "RGBA(37,0,191,1)",
                        borderWidth: 1,
                        hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                        hoverBorderColor: "RGBA(0,255,0,0.99)",
                        data: [],
                    },
                ],
            },
        };
    },
    computed: {
        xAxisLabel() {
            return this.filters.type === "lga" ? "Local Government" : "Skills Area";
        },
        // yAxisLabel() {
        //     return this.filters.type === "lga" ? "Training Center" : "No. of Centres Offering Skills Area";
        // },
        chatoptions() {
            return {
                layout: {
                    padding: { left: 0, right: 8, top: 0, bottom: 0 },
                },
                scales: {
                    yAxes: [
                        {
                            scaleLabel: {
                                display: true,
                                labelString: this.yAxisLabel,
                                fontSize: 14,
                                fontStyle: "bold",
                            },
                            ticks: { beginAtZero: true, fontSize: 12 },
                        },
                    ],
                    xAxes: [
                        {
                            scaleLabel: {
                                display: true,
                                labelString: this.xAxisLabel,
                                fontSize: 14,
                                fontStyle: "bold",
                            },
                            ticks: { fontSize: 12 },

                        },
                    ],
                },
                legend: { display: true },
                responsive: true,
                maintainAspectRatio: false,
            };
        },
    },
    methods: {
        getChatData() {
            this.loading = true;
            axios
                .post(route("ogsq.training_center.admin.dashboard.train_center_by_distribution"), {
                    filters: this.filters,
                })
                .then((res) => {
                    if (this.filters.type == 'lga') {

                        this.chartdata.labels = res.data.data.LGA;
                        this.chartdata.datasets[0].data = res.data.data.center_data;
                    }
                    if (this.filters.type == 'skil_area') {
                        this.chartdata.labels = res.data.data.skill_area;
                        this.chartdata.datasets[0].data = res.data.data.center_data;
                    }
                })
                .catch((err) => {
                    console.error("Error fetching chart data:", err);
                })
                .finally(() => {
                    this.loading = false;
                    this.chatComponentKey++;
                });
        },
    },
    mounted() {
        this.getChatData();
    },
};
</script>

<style scoped>
.chart-container {
    position: relative;
    width: 100%;
}

.widget-chart-wrapper {
    padding: 0;
}

.card-body {
    padding: 1rem;
}
</style>