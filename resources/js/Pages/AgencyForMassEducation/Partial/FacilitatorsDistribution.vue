<template>
	<div class="main-card mb-3 card">
		<div class="card-body">
			<div class="d-flex">
				<h5 class="card-title">
					Facilitators Distribution
				</h5>
				<div class="input-group mb-3 col-6">
					<div class="input-group-prepend">
						<label class="input-group-text">Centre Type</label>
					</div>
					<select class="custom-select" v-model="selectedCenter" @change="getChatData">
    <option value="">Choose Center Type</option>
    <option v-for="center in center_types" :key="center.center_type_id" :value="center.center_type_id">
        {{ center.name }} Center
    </option>
</select>


				</div>

			</div>

			<div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0 chart-container">
				<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
				<BarChat v-if="!loading" :chartdata="chartdata" :options="chatoptions" :centerType="selectedCenter" />
			</div>
		</div>
	</div>
</template>

<script>
import BarChat from '../../Charts/chart';
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		BarChat,
		VueElementLoading,
	},
	data: () => ({
    center_types: [],
	selectedCenter: "",
    chartdata: {
        labels: [],
        datasets: [],
    },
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
            y: {
                ticks: {
                    display: true,
                    beginAtZero: true,
                    font: { size: 12 },
                },
                grid: {
                    display: true,
                },
            },
            x: {
                ticks: {
                    display: true,
                    font: { size: 12 },
                },
                grid: {
                    display: true,
                },
            },
        },
        plugins: {
            legend: {
                display: true,
                labels: {
                    font: { size: 12 },
                },
            },
        },
        responsive: true,
        maintainAspectRatio: false,
    },
    loading: false,
}),


	methods: {
		getAllCenterTypes() {
    this.loading = true;
    return axios.get(route("ame.center.get_center_types"))
        .then((res) => {
            this.center_types = res.data.data || [];
        })
        .catch((error) => {
            console.error('Error fetching center types:', error);
            this.center_types = [];
        })
        .finally(() => {
            this.loading = false;
        });
},


getChatData() {
    this.loading = true;

    const params = this.selectedCenter ? { center_type_id: this.selectedCenter } : {};

    axios.get(route('ame.facilitator_overview'), { params })
        .then((res) => {
            const facilitators = res.data;

            const allLgas = facilitators.map(item => item.lga_name);

            const datasets = [
                {
                    label: "Male",
                    backgroundColor: "RGBA(37,0,191,0.32)",
                    borderColor: "RGBA(37,0,191,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: facilitators.map(item => parseInt(item.male_count) || 0),
                },
                {
                    label: "Female",
                    backgroundColor: "RGBA(0,254,0,0.32)",
                    borderColor: "RGBA(0,254,0,1)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(225,0,0,0.23)",
                    hoverBorderColor: "RGBA(0,255,0,0.99)",
                    borderCapStyle: "round",
                    data: facilitators.map(item => parseInt(item.female_count) || 0),
                },
                {
                    label: "Total",
                    backgroundColor: "RGBA(55, 18, 66, 0.76)",
                    borderColor: "RGBA(220, 66, 150, 0.76)",
                    borderWidth: 1,
                    hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
                    hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
                    borderCapStyle: "round",
                    data: facilitators.map(item => parseInt(item.total_facilitators) || 0),
                }
            ];

            this.chartdata = {
                labels: allLgas,
                datasets,
            };

            this.loading = false;
        })
        .catch(error => {
            console.error("Error fetching facilitator data:", error);
            this.loading = false;
        });
}



	},

	mounted() {
    this.selectedCenter = "";
    this.getAllCenterTypes().then(() => {
        this.getChatData();
    });
}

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
