<template>
    <div class="row">
          <VueElementLoading
            :active="analytics_loading"
            spinner="line-scale"
            color="var(--primary)"
          />
      
          <div class="col-md-6">
            <div class="card mb-3 widget-chart widget-chart2 text-left">
              <div class="widget-chart-content d-flex justify-content-center align-items-center">
                <div class="widget-chart-flex">
                  <div class="widget-title p-2" style="border: 1px solid #0b5a04; border-radius: 50%; background-color: #0b5a04;">
                    <i class="vsm-icon text-white fas fa-book" style="font-size: 22px;"></i>
                  </div>
                  <div
                    class="widget-subtitle opacity-7 pl-5"
                    style="border-left: 1px solid black; font-weight: bolder;"
                  >
                    <span style="font-size: 20px; color: #038201;">
                      980
                    </span>
                    <br />
                    <span>
                      Reviewers
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
          <div class="col-md-6">
            <div class="card mb-3 widget-chart widget-chart2 text-left">
              <div class="widget-chart-content d-flex justify-content-center align-items-center">
                <div class="widget-chart-flex ">
                  <div class="widget-title p-2" style="border: 1px solid #0b5a04; border-radius: 50%; background-color: #0b5a04;">
                    <i class="vsm-icon text-white fa fa-users" style="font-size: 22px;"></i>
                  </div>
                  <div
                    class="widget-subtitle opacity-7 pl-5"
                    style="border-left: 1px solid black; font-weight: bolder;"
                  >
                    <span>
                      <span style="font-size: 20px; color: #038201;">
                        980
                      </span>
                      <br />
                      <span>
                        Reviewers
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
        </div>
  </template>
  
  <script>
  import VueElementLoading from 'vue-element-loading'
  export default {
  components: {
      VueElementLoading,
    },
    //  data: () => ({
    //      school_analytics: {},
    //      analytics_loading: false,
    //  }),
     methods: {
    //      getAnalytics(filters = null) {
    //           this.analytics_loading = true
    //     axios
    //       .post(this.route('core.structure.school.analytics'), {
    //         filters: filters,
    //       })
    //       .then((res) => {
    //         this.school_analytics = res.data.data
    //       })
    //       .catch((err) => {
    //         // this.$swal("Error", "Network Issue.Pls try again ", "error");
    //       })
    //       .finally(() => {
    //         this.analytics_loading = false
    //       })
    //   },
     },
     mounted() {
    //   this.getAnalytics()
    },
  }
  </script>
  
  <style scoped>
  .widget-chart {
    text-align: center;
    padding: 2rem !important;
    position: relative;
  }
  .widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
  }
  
  .widget-chart2 .widget-chart-flex .widget-title {
    font-size: 1rem !important;
    position: absolute;
    top: 10px;
    left: 5px;
  }
  
  .widget-chart2 .widget-chart-flex .widget-subtitle {
    font-size: 1rem !important;
    line-height: 1.75;
    margin-left: 10px !important;
  }
  
  .widget-chart .widget-numbers {
    font-weight: 700 !important;
    font-size: 1rem !important;
    display: block;
    line-height: 1;
    margin: 0.4rem auto;
  }
  </style>