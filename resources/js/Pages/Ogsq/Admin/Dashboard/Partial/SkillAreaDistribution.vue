<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
      <div class="d-flex">
        <h5 class="card-title">Skills Area Distribution</h5>
        <div class="input-group mb-3 col-4">
          <div class="input-group-prepend">
            <label class="input-group-text" for="inputGroupSelect01"
              >Centre Type</label
            >
          </div>
          <select class="custom-select">
            <option selected>Choose...</option>
            <option>Qualification</option>
            <option>Certification</option>
            <option>L.G.A</option>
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
              labelString: "Number of Qualifications",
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
              labelString: "Skill Area",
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
          label: "LITERACY CENTER",
          backgroundColor: "RGBA(37,0,191,0.32)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [65, 59, 80, 81, 56],
        },
        {
          label: "VOCATIONAL CENTER",
          backgroundColor: "RGBA(0,254,0,0.32)",
          borderColor: "RGBA(0,254,0,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [62, 55, 75, 78, 52],
        },
        {
          label: "TOTAL",
          backgroundColor: "RGBA(55, 18, 66, 0.76)",
          borderColor: "RGBA(220, 66, 150, 0.76)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
          hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
          borderCapStyle: "round",
          data: [127, 114, 155, 159, 108],
        },
      ],
    },
    loading: false,
  }),

  methods: {
    getChatData() {
      this.loading = true;

      // Dummy data (updated to match labels)
      const dummyData = {
        CLASS: ["Abeokuta", "Ijebu-Ode", "Sagamu", "Ikenne", "Yewa"],
        literacyCenter: [65, 59, 80, 81, 56],
        vocationalCenter: [62, 55, 75, 78, 52],
      };

      // Simulate API call with delay
      setTimeout(() => {
        this.chartdata.labels = dummyData.CLASS;
        this.chartdata.datasets[0].data = dummyData.literacyCenter;
        this.chartdata.datasets[1].data = dummyData.vocationalCenter;
        this.chartdata.datasets[2].data = dummyData.literacyCenter.map(
          (val, idx) => val + dummyData.vocationalCenter[idx]
        );
        this.loading = false;
      }, 1000);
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
