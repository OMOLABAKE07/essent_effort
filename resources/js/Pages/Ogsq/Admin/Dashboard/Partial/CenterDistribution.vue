<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
      <div class="d-flex">
        <h5 class="card-title">Training Centre Distribution</h5>
        <div class="input-group mb-3 col-4">
          <div class="input-group-prepend">
            <label class="input-group-text" for="inputGroupSelect01"
              >Check by</label
            >
          </div>
          <select
            class="custom-select"
            v-model="filters.type"
            @change="getChatData()"
          >
            <option selected>Choose...</option>
            <option value="lga">L.G.A</option>
            <option value="skil_area">SKILLS AREA</option>
          </select>
        </div>
      </div>
      <div
        class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0 chart-container"
      >
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <BarChat
          v-if="!loading"
          :chartdata="chartdata"
          :options="chatoptions"
        />
      </div>
    </div>
  </div>
</template>
  
  <script>
import BarChat from "../../../../Charts/chart";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    BarChat,
    VueElementLoading,
  },
  data: () => ({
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
            scaleLabel: {
              display: true,
              labelString: "Traininig Center",
              fontSize: 14,
              fontStyle: "bold",
            },
            ticks: {
              beginAtZero: true,
              fontSize: 12,
            },
            gridLines: {
              display: true,
            },
          },
        ],
        xAxes: [
          {
            scaleLabel: {
              display: true,
              labelString: "Local Government",
              fontSize: 14,
              fontStyle: "bold",
            },
            ticks: {
              fontSize: 12,
            },
            gridLines: {
              display: true,
            },
            categoryPercentage: 0.5,
            barPercentage: 0.5,
          },
        ],
      },
      legend: {
        display: false,
        labels: {
          fontSize: 12,
        },
      },
      responsive: true,
      maintainAspectRatio: false,
    },
    chartdata: {
      labels: ["Abeokuta", "Ijebu-Ode", "Sagamu", "Ikenne", "Yewa"],
      datasets: [
        {
          backgroundColor: "RGBA(37,0,191,0.32)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [65, 59, 80, 81, 56],
        },
      ],
    },
    loading: false,
    filters: {
      type: "lga",
    },
  }),

  methods: {
    // const dummyData = {
    //     LGA: ["Abeokuta", "Ijebu-Ode", "Sagamu", "Ikenne", "Yewa"],
    //   };
    //   this.chartdata.labels = dummyData.LGA;
    //   this.chartdata.datasets[1].data = res.data.data.center_data;

    getChatData() {
      axios
        .post(
          route(
            "ogsq.training_center.admin.dashboard.train_center_by_distribution"
          ),
          {
            filters: this.filters,
          }
        )
        .then((res) => {
          return console.log(res.data, 8384874);

          this.chartdata.labels = res.data.data.LGA;
          this.chartdata.datasets[2].label = "MALE";
          this.chartdata.datasets[2].data = res.data.data.MALE;
          this.chartdata.datasets[1].label = "FEMALE";
          this.chartdata.datasets[1].data = res.data.data.FEMALE;
          this.chartdata.datasets[0].label = "TOTAL";
          this.chartdata.datasets[0].data = res.data.data.TOTAL;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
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
  /* height: 300px; */
  /* Same height as the previous chart */
  width: 100%;
  /* Ensure it takes full width of the container */
}

/* Optional: Adjust padding/margins if needed */
.widget-chart-wrapper {
  padding: 0;
}

/* Ensure the card body doesn't add extra space */
.card-body {
  padding: 1rem;
}
</style>
  