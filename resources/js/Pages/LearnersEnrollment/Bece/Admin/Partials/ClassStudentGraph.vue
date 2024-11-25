<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
      <h5 class="card-title">Distribution of Applicants by LG of Ogun</h5>
      <div class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />

        <div class="row">
          <div class="col-md-6 mt-2 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Batches</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.bece_admissions"
                @change="getBeceSchoolDistribution()"
              >
                <option value="">--select--</option>
                <option
                  v-for="(adm, i) in bece_admissions"
                  :key="i"
                  :value="adm.id"
                >
                  {{ adm.session.session_name + "|" + adm.admission_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mt-2 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Category</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_category"
                @change="getBeceSchoolDistribution()"
              >
                <option value="">--select--</option>
                <option value="All">All</option>
                <option value="aprivate">A.Private</option>
                <option value="uprivate">U.Private</option>
                <option value="Public">Public</option>
              </select>
            </div>
          </div>
        </div>
        <div class="text-center">
          <BarChat
            v-if="!loading"
            :chartdata="chartdata"
            :options="chatoptions"
          />
        </div>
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
    bece_admissions: {},
    filters: {
      bece_admissions: "",
      school_category: "All",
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
      maintainAspectRatio: false,
    },
    chartdata: {
      labels: [],
      datasets: [
        {
          label: "MALE",
          backgroundColor: "RGBA(37,0,191,0.32)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [
            63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81, 12, 43, 65, 54, 55, 43,
            22, 20,
          ],
        },
        {
          label: "FEMALE",
          backgroundColor: "RGBA(0,254,0,0.32)",
          borderColor: "RGBA(0,254,0,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [
            63, 59, 80, 81, 56, 55, 40, 80, 81, 56, 55, 40, 63, 59, 80, 81, 12,
            43, 65, 54,
          ],
        },
        {
          label: "TOTAL",
          backgroundColor: "#cf7373",
          borderColor: "#d50707",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [
            63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81, 12, 55, 40, 80, 81, 56,
            55, 40, 63,
          ],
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
          //   console.log(res)
          //   this.chartdata.labels = res.data.data.CLASS;
          //   this.chartdata.datasets[0].label = "MALE";
          //   this.chartdata.datasets[0].data = res.data.data.MALE;
          //   this.chartdata.datasets[1].label = "FEMALE";
          //   this.chartdata.datasets[1].data = res.data.data.FEMALE;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getActiveBeceAdmission() {
      axios
        .get(route("admission.getOpenedAdmissions", { id: 2 }))
        .then((res) => {
          this.admissions = res.data;
          this.filters.bece_admissions = this.admissions.id;
          this.getActiveAdmissions();
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },
    getActiveAdmissions() {
      let url = this.route("admission.getBeceAdmissions");
      axios.get(url).then((res) => {
        this.bece_admissions = res.data;
        this.getBeceSchoolDistribution();
      });
    },

    getBeceSchoolDistribution() {
      this.loading = true;
      let url = route(
        "learners_enrollment.bece.admin.analytics.get_distribution"
      );
      axios
        .post(url, this.filters)
        .then(({ data }) => {
          this.chartdata.labels = data.lga;
          this.chartdata.datasets[0].label = "MALE";
          this.chartdata.datasets[0].data = data.male;
          this.chartdata.datasets[1].label = "FEMALE";
          this.chartdata.datasets[1].data = data.female;
          this.chartdata.datasets[2].label = "TOTAL";
          this.chartdata.datasets[2].data = data.total;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
  },

  mounted() {
    this.getActiveBeceAdmission();
  },
};
</script>

<style>
</style>
