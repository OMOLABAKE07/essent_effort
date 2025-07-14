<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
      <h5 class="card-title">
        Student Enrolment Analysis at
        {{
          $page.props.active_week.session_term.session.session_name +
          " | " +
          $page.props.active_week.session_term.term.term_name
        }}
      </h5>
      <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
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
import BarChat from "../../Charts/chart";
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
      labels: [],
      datasets: [
        {
          label: "CE",
          backgroundColor: "RGBA(37,0,191,0.32)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [63, 59, 80, 81, 56, 55, 40],
        },
        {
          label: "BECE",
          backgroundColor: "RGBA(0,254,0,0.32)",
          borderColor: "RGBA(0,254,0,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [63, 59, 80, 81, 56, 55, 40],
        },
      ],
    },
    loading: false,
  }),

  methods: {
    getChatData() {
      this.loading = true;
      axios
        .get(
          route("api.get_stdent_class_analytics", {
            school_id: this.$page.props.auth.school.id || -1,
          })
        )
        .then((res) => {
          // console.log(res)
          this.chartdata.labels = res.data.data.CLASS;
          this.chartdata.datasets[0].label = "MALE";
          this.chartdata.datasets[0].data = res.data.data.MALE;
          this.chartdata.datasets[1].label = "FEMALE";
          this.chartdata.datasets[1].data = res.data.data.FEMALE;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },

  mounted() {
    this.getChatData();
  },
};
</script>

<style>
</style>