<template>
  <div>
      <div class="row my-2">
      <div class="col">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div>
              <div class="widget-title text-center">
                <h5 class="text-dark">{{ data.total_school || 0}}</h5> 
                <span class="text-primary"> SCHOOLS</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div>
              <div class="widget-title text-center">
                <h5 class="text-dark">{{ data.total_primary || 0}}</h5> 
                <span class="text-primary"> PRIMARY</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div>
              <div class="widget-title text-center">
                <h5 class="text-dark">{{ data.total_junior || 0}}</h5> 
                <span class="text-primary"> JUNIOR</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div>
              <div class="widget-title text-center">
                <h5 class="text-dark">{{ data.total_senior || 0}}</h5> 
                <span class="text-primary"> SENIOR</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div>
              <div class="widget-title text-center">
                <h5 class="text-dark">{{ data.total_combined || 0}}</h5> 
                <span class="text-primary"> COMBINED</span>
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
    chatComponentKey: 0,
    analytics_data:{},
    school_analytics_data:{},
    data: {
      total_school:0,
      total_junior:0,
      total_senior:0,
      total_combined:0,
    },
    loading: false,

   
  }),

  methods: {
   
    getSchAnalyticData() {
      this.loading1 = true;
      axios
        .post(route("core.structure.school.analytics"))
        .then((res) => {
          if(res.data.status){
            this.data.total_school = res.data.data.total_school
            this.data.total_primary = res.data.data.total_primary
            this.data.total_junior = res.data.data.total_junior
            this.data.total_primary = res.data.data.total_primary
            this.data.total_senior = res.data.data.total_senior
            this.data.total_combined = res.data.data.total_combine
          }
        })
        .catch((err) => {
        
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getSchAnalyticData();
  },
};
</script>

<style>

</style>