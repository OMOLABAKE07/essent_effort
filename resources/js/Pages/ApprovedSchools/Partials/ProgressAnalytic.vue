<template>
  <div class="row mt-3">
    <VueElementLoading
      :active="analytics_loading"
      spinner="line-scale"
      color="var(--primary)"
    />

    <div class="col-md-4">
      <div class="card-shadow mb-3 widget-chart widget-chart2 text-left card">
        <div class="widget-content p-0 w-100">
          <div class="text-dark text-center">
            <h2 class="text-left mb-0 text-bold font-weight-light">
              Schools
            </h2>
            <h3
              class="mt-1 text-bold font-weight-bold mb-0 text-left"
              style="letter-spacing: 4px; font-size: 45px; font-weight: 700"
            >
			{{ school_analytics.total_school ? Number(school_analytics.total_school).toLocaleString() : '0' }}
            </h3>
          </div>
          	<div class="widget-chart-flex mt-2">
				<div class="widget-title opacity-7 pr-2">
					<span class="text-primary">
					Pub .-
					<span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
						{{ Number(school_analytics.total_public).toLocaleString() }}
					</span>
					</span>
				</div>
				<div class="widget-title opacity-7 pl-2" style="border-left: 1px solid black;">
					<span class="text-primary">
					Pri .-
					<span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
						{{Number(school_analytics.total_primary).toLocaleString()  }}
					</span>
					</span>
				</div>
			</div>

          <div class="widget-content-outer mt-4">
            <strong class="text-dark"
              >Public Primary : (<strong>{{ school_analytics.total_primary_public ? Number(school_analytics.total_primary_public ).toLocaleString() : '0' }}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="school_analytics.percentage_primary_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + school_analytics.percentage_primary_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ school_analytics.percentage_primary_public ? Number(school_analytics.percentage_primary_public).toLocaleString() :'0'}}%
              </div>
            </div>

            <strong class="text-dark"
              >Public Junior : (<strong>{{ school_analytics.total_junior_public ? Number(school_analytics.total_junior_public).toLocaleString() :'0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="school_analytics.percentage_junior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + school_analytics.percentage_junior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{  school_analytics.percentage_junior_public ? school_analytics.percentage_junior_public : '0' }}%
              </div>
            </div>

            <strong class="text-dark"
              >Public Senior : (<strong>{{ school_analytics.total_senior_public ? Number(school_analytics.total_senior_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="school_analytics.percentage_senior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + school_analytics.percentage_senior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ school_analytics.percentage_senior_public ? school_analytics.percentage_senior_public : '0' }}%
              </div>
            </div>

            <strong class="text-dark"
              >Public Combined : (<strong>{{ school_analytics.total_combine_public ? Number(school_analytics.total_combine_public).toLocaleString() :'0' }}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="school_analytics.percentage_combine_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + school_analytics.percentage_combine_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ school_analytics.percentage_combine_public ? school_analytics.percentage_combine_public : '0' }}%
              </div>
            </div>

          

          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-shadow mb-3 widget-chart widget-chart2 text-left card">
        <div class="widget-content p-0 w-100">
            <div class="text-dark text-center">
            <h2 class="text-left mb-0 text-bold font-weight-light">
              Teachers
            </h2>
            <h3
              class="mt-1 text-bold font-weight-bold mb-0 text-left"
              style="letter-spacing: 4px; font-size: 45px; font-weight: 700"
            >
			{{ teacher_analytics.total_teachers ? Number(teacher_analytics.total_teachers).toLocaleString() : '0'  }}
            </h3>
          </div>
          <div class="widget-chart-flex mt-2"><div class="widget-title opacity-7 pr-2"><span class="text-primary">
              Male .-
              <span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
                {{ teacher_analytics.total_male ? Number(teacher_analytics.total_male).toLocaleString() : '0'}}
              </span></span></div> <div class="widget-title opacity-7 pl-2" style="border-left: 1px solid black;"><span class="text-primary">
              Female .-
              <span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
                {{teacher_analytics.total_female ? Number(teacher_analytics.total_female).toLocaleString() : '0' }}
              </span></span></div></div>
          <div class="widget-content-outer mt-4">
            <strong class="text-dark"
              >Public Primary : (<strong> {{teacher_analytics.total_primary_public ? Number(teacher_analytics.total_primary_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="teacher_analytics.percentage_primary_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + teacher_analytics.percentage_primary_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{teacher_analytics.percentage_primary_public ? teacher_analytics.percentage_primary_public :'0' }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Junior : (<strong>{{teacher_analytics.total_junior_public ? Number(teacher_analytics.total_junior_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="teacher_analytics.percentage_junior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + teacher_analytics.percentage_junior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ teacher_analytics.percentage_junior_public ? teacher_analytics.percentage_junior_public :'0' }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Senior : (<strong>{{ teacher_analytics.total_senior_public ? Number(teacher_analytics.total_senior_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="teacher_analytics.percentage_senior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + teacher_analytics.percentage_senior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ teacher_analytics.percentage_senior_public }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Combined : (<strong>{{teacher_analytics.total_combine_public ? Number(teacher_analytics.total_combine_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="teacher_analytics.percentage_combine_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + teacher_analytics.percentage_combine_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{teacher_analytics.percentage_combine_public ? teacher_analytics.percentage_combine_public : '0' }}%
              </div>
            </div>
           

          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-shadow mb-3 widget-chart widget-chart2 text-left card">
        <div class="widget-content p-0 w-100">
            <div class="text-dark text-center">
            <h2 class="text-left mb-0 text-bold font-weight-light">
              Learners
            </h2>
            <h3
              class="mt-1 text-bold font-weight-bold mb-0 text-left"
              style="letter-spacing: 4px; font-size: 45px; font-weight: 700"
            >
			{{ learners_analytics.total_learners ? Number(learners_analytics.total_learners).toLocaleString() : '0' }}
            </h3>
          </div>
          <div class="widget-chart-flex mt-2"><div class="widget-title opacity-7 pr-2"><span class="text-primary">
              Male .-
              <span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
				{{ learners_analytics.total_male ? Number(learners_analytics.total_male).toLocaleString() : '0' }}
              </span></span></div> <div class="widget-title opacity-7 pl-2" style="border-left: 1px solid black;"><span class="text-primary">
              Female .-
              <span class="widget-numbers text-danger d-block" style="font-weight: 500; font-size: 12px; display: inline !important;">
                {{ learners_analytics.total_female ? Number(learners_analytics.total_female).toLocaleString() : '0'}}
              </span></span></div></div>
          <div class="widget-content-outer mt-4">
            <strong class="text-dark"
              >Public Primary : (<strong>{{ learners_analytics.total_primary_public ?  Number(learners_analytics.total_primary_public).toLocaleString() : '0' }}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="learners_analytics.percentage_primary_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + learners_analytics.percentage_primary_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ learners_analytics.percentage_primary_public ? learners_analytics.percentage_primary_public : '0' }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Junior : (<strong>{{ learners_analytics.total_junior_public ? Number(learners_analytics.total_junior_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="learners_analytics.percentage_junior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + learners_analytics.percentage_junior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ learners_analytics.percentage_junior_public ? learners_analytics.percentage_junior_public : '0' }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Senior : (<strong>{{ learners_analytics.total_senior_public ? Number(learners_analytics.total_senior_public).toLocaleString() : '0'}}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="learners_analytics.percentage_senior_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + learners_analytics.percentage_senior_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ learners_analytics.percentage_senior_public ? learners_analytics.percentage_senior_public : '0' }}%
              </div>
            </div>
            <strong class="text-dark"
              >Public Combined : (<strong>{{ learners_analytics.total_combine_public ? Number(learners_analytics.total_combine_public).toLocaleString() : '0' }}</strong
              >)</strong
            >
            <div class="widget-content-wrapper">
              <div class="widget-content-left w-100">
                <div class="progress-bar-xs progress">
                  <div
                    class="progress-bar bg-success"
                    role="progressbar"
                    :aria-valuenow="learners_analytics.percentage_combine_public + '%'"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    :style="'width:' + learners_analytics.percentage_combine_public + '%'"
                  ></div>
                </div>
              </div>
              <div class="widget-numbers mt-0 fsize-3 text-success">
                {{ learners_analytics.percentage_combine_public ? learners_analytics.percentage_combine_public : '0' }}%
              </div>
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
    school_analytics: {},
	teacher_analytics:{},
	learners_analytics:{},
    analytics_loading: false,
  }),
  methods: {
    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(this.route("edu_analytics.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data;
          this.teacher_analytics = res.data.teacher_analytics;
          this.learners_analytics = res.data.learners_analytics;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.analytics_loading = false;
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
