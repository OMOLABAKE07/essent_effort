<template>
  <div class="row">
    <VueElementLoading
      :active="analytics_loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-md-3">
      <div class="card mb-3 widget-chart widget-chart2 text-left">
        <div class="widget-chart-content">
          <div class="widget-chart-flex">
            <div class="widget-title">
              <span class="text-primary">Training Centres.</span>
              <span class="widget-numbers text-dark">
                {{ trainCenterAnalytic?.total_training_centers }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card mb-3 widget-chart widget-chart2 text-left">
        <div class="widget-chart-content">
          <div class="widget-chart-flex">
            <div class="widget-title">
              <span class="text-primary">Skills Area</span>
              <span class="widget-numbers text-dark">
                {{ trainCenterAnalytic?.total_skill_areas }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card mb-3 widget-chart widget-chart2 text-left">
        <div class="widget-chart-content">
          <div class="widget-chart-flex">
            <div class="widget-title">
              <span class="text-primary">Qualifications</span>
              <span class="widget-numbers text-dark">
                {{ trainCenterAnalytic?.total_qualifications }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card mb-3 widget-chart widget-chart2 text-left">
        <div class="widget-chart-content">
          <div class="widget-chart-flex">
            <div class="widget-title">
              <span class="text-primary">Certification Issued</span>
              <span class="widget-numbers text-dark">
                {{ trainCenterAnalytic?.total_certifications_issued }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueElementLoading,
  },
  data: () => ({
    trainCenterAnalytic: {},
    analytics_loading: false,
  }),
  methods: {
    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(
          this.route(
            "ogsq.training_center.admin.dashboard.admin_dashboard_analytic_overview"
          )
        )
        .then((res) => {
          this.analytics_loading = false;
          this.trainCenterAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAnalytics();
  },
};
</script>

<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}

.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
