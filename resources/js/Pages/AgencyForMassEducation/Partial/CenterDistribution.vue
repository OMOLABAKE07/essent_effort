<template>
    <div class="main-card mb-3 card">
        <div class="card-body">
            <h5 class="card-title">
                Center Distribution
            </h5>
            <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0 chart-container">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <BarChat v-if="!loading" :chartdata="chartdata" :options="chatoptions" />
            </div>
        </div>
    </div>
</template>

<script>
import BarChat from '../../Charts/chart';
import VueElementLoading from "vue-element-loading";
import axios from 'axios';

export default {
    components: {
        BarChat,
        VueElementLoading,
    },
    data: () => ({
        sessionName: "2024/2025",
        termName: "First Term",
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
                        fontSize: 8,
                    },
                    gridLines: {
                        display: true,
                    },
                }],
                xAxes: [{
                    ticks: {
                        display: true,
                        fontSize: 8,
                    },
                    gridLines: {
                        display: true,
                    },
                    categoryPercentage: 0.6,
                    barPercentage: 0.7,
                }],
            },
            legend: {
                display: true,
                labels: {
                    fontSize: 8,
                },
            },
            responsive: true,
            maintainAspectRatio: false,
        },
        chartdata: {
            labels: [],
            datasets: [
                {
                    label: "Literacy Center",
                    backgroundColor: "RGBA(37,0,191,0.32)",
                    borderColor: "RGBA(37,0,191,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: [],
                },
                {
                    label: "Vocational Center",
                    backgroundColor: "RGBA(0,254,0,0.32)",
                    borderColor: "RGBA(0,254,0,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: [],
                },
            ],
        },
        loading: false,
    }),

    methods: {
        getChatData() {
    this.loading = true;



    axios.get(route('ame.center.center_distribution'))
        .then((res) => {
            const centers = res.data;

            // Extract all LGAs (even those with no centers)
            const allLgas = [...new Set(centers.map(item => item.lga_name))];

            // Extract unique center types, ensuring no `null`
            const centerTypes = [...new Set(centers
                .map(item => item.center_type_name)
                .filter(name => name || name === "")) // Allow empty strings but not `null`
            ];

            // Use predefined colors for the first two centers, defaulting extra ones to a backup color
            const colors = [
                { bg: "RGBA(37,0,191,0.32)", border: "RGBA(37,0,191,1)" }, // Male color
                { bg: "RGBA(0,254,0,0.32)", border: "RGBA(0,254,0,1)" }, // Female color
                { bg: "RGBA(255,99,132,0.2)", border: "RGBA(255,99,132,1)" } // Fallback for extra centers
            ];

            // Generate dataset ensuring all LGAs are included
            const datasets = centerTypes.map((centerType, index) => ({
                label: centerType || "UNKNOWN CENTER", // Handle missing names
                backgroundColor: colors[index]?.bg || colors[2].bg, // Use predefined colors or fallback
                borderColor: colors[index]?.border || colors[2].border,
                borderWidth: 1,
                data: allLgas.map(lga => {
                    const entry = centers.find(item => item.lga_name === lga && item.center_type_name === centerType);
                    return entry ? entry.center_count : 0; // Default to 0 if no data
                }),
                categoryPercentage: 0.5,
                barPercentage: 0.5,
            }));

            // Add TOTAL dataset
            // datasets.push({
            //     label: "TOTAL",
            //     backgroundColor: "RGBA(55, 18, 66, 0.76)",
            //     borderColor: "RGBA(220, 66, 150, 0.76)",
            //     borderWidth: 1,
            //     data: allLgas.map(lga => {
            //         return centers
            //             .filter(item => item.lga_name === lga)
            //             .reduce((sum, item) => sum + item.facilitator_count, 0);
            //     }),
            // });

            // Update chart data
            this.chartdata = {
                labels: allLgas, // Use LGAs directly from the response
                datasets,
            };

            this.loading = false;
        })
        .catch(error => {
            console.error("Error fetching center data:", error);
            this.loading = false;
        });
}
    },
	created() {
		eventBus.$on("center_type_id", (data) => {
			this.getChatData();
		});
	},

    mounted() {
        this.getChatData();
    },
	beforeDestroy() {
		eventBus.$off('center-type-selected');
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