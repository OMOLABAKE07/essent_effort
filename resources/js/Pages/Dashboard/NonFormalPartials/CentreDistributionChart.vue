<template>
    <div class="main-card mb-3 card">
        <div class="card-header">
            <h5 class="card-title">Centre Distribution</h5>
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
        school_category: '',
        chatComponentKey: 0,
        school_type: {},
        school_type_id: '',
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
                yAxes: [
                    {
                        ticks: {
                            display: true,
                            beginAtZero: true,
                        },
                        gridLines: {
                            display: true,
                        },
                    },
                ],
                xAxes: [
                    {
                        ticks: {
                            display: true,
                        },
                        gridLines: {
                            display: true,
                        },
                    },
                ],
            },
            legend: {
                display: true,
            },
            responsive: true,
            maintainAspectRatio: true,
        },
        chartdata: {
            labels: ['Abeokuta', 'Ijebu ode', 'Ijebu East', 'Ijebu North', 'Ijebu South'],
            datasets: [
                {
                    label: "",
                    backgroundColor: "RGBA(37,0,191,0.32)",
                    borderColor: "RGBA(37,0,191,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: [10, 30, 40, 50, 60],
                },
                {
                    label: "Literacy",
                    backgroundColor: "RGBA(0,254,0,0.32)",
                    borderColor: "RGBA(0,254,0,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: [10, 20, 30, 40, 60],
                },
                {
                    label: "Vocational",
                    backgroundColor: "RGBA(55, 18, 66, 0.76)",
                    borderColor: "RGBA(220, 66, 150, 0.76)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
                    hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
                    borderCapStyle: "round",
                    data: [20, 23, 12, 45, 87],
                },
                {
                    label: "Religion",
                    backgroundColor: "rgba(208, 224, 39, 1)",
                    borderColor: "rgba(208, 224, 39, 1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
                    hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
                    borderCapStyle: "round",
                    data: [65, 12, 80, 12, 30],
                }
            ],
        },
        loading: false,
    }),

    methods: {
        // getSchoolType() {
        //     this.loading = true;
        //     axios
        //         .get(route("api.get_school_type"))
        //         .then((res) => {
        //             this.school_type = res.data.data
        //         })
        //         .catch((err) => { })
        //         .finally(() => {
        //             this.loading = false;
        //         });

        // },
        // getChatData(school_category = null) {
        //     if (school_category != null) {
        //         if (school_category == true) {
        //             school_category = 'public';
        //         } else {
        //             school_category = 'private';
        //         }
        //     }
        //     this.loading = true;
        //     axios
        //         .post(route("core.structure.school.lga_analytics", { school_category: school_category }))
        //         .then((res) => {
        //             this.chartdata.labels = res.data.data.LGA;

        //             this.chartdata.datasets[0].label = "TOTAL";
        //             this.chartdata.datasets[0].data = res.data.data.TOTAL;
        //             this.chartdata.datasets[1].label = "Primary";
        //             this.chartdata.datasets[1].data = res.data.data.PRIMARY_TOTAL;
        //             this.chartdata.datasets[2].label = "Junior";
        //             this.chartdata.datasets[2].data = res.data.data.JUNIOR_TOTAL;
        //             this.chartdata.datasets[3].label = "Senior";
        //             this.chartdata.datasets[3].data = res.data.data.SENIOR_TOTAL;
        //             this.chartdata.datasets[4].label = "Combine";
        //             this.chartdata.datasets[4].data = res.data.data.COMBINE_TOTAL;
        //         })
        //         .catch((err) => { })
        //         .finally(() => {
        //             this.loading = false;
        //             this.chatComponentKey += 1;
        //         });
        // },
    },
    mounted() {
        // this.getSchoolType();
        // this.getChatData();
    }
}
</script>

<style>
#chart-select {
    width: 38% !important;
    margin-left: 20%;
    display: inline;
}
</style>