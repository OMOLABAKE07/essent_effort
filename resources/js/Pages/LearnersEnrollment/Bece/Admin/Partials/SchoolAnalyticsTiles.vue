<template>
  <div>
    <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />

        <div class="col-12">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total Schools.</span>
                  <span class="widget-numbers text-dark">
                    {{ 5635 }} | {{ 7324 }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Public. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 20px;"
                    >
                        {{ 1576 }} | {{ 3324 }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Private. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 20px;"
                    >
                        {{ 4535 }} | {{ 3324 }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

    </div>
    <div class="card">
        <div class="row mb-3">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <th></th>
                            <th class="text-center">Male <br /> <span class="other-txt">(Pop | Reg)</span></th>
                            <th class="text-center">Female <br /> <span class="other-txt">(Pop | Reg)</span></th>
                            <th class="text-center">Total <br /> <span class="other-txt">(Pop | Reg)</span></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Public</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                            </tr>
                            <tr>
                                <td>Private</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                                <td>18,989 | 10,342</td>
                            </tr>
                        </tbody>
                    </table>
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
    filters : {
            bece_admissions : "",
            school_category : "All"
        },
    school_analytics_data:{},
    data: {
      total_school:0,
      total_junior:0,
      total_senior:0,
      total_combined:0,
    },
    loading: false,
    analytics_loading: false,
    bece_admissions:{}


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

    getBeceSchoolDistribution(){
        this.loading = true;
        let url = route('learners_enrollment.bece.admin.analytics.get_school_distribution');
        axios.post(url, this.filters)
        .then(({ data }) => {
            console.log(data)
            this.loading = false;
        })
        .catch((err) => {
            this.loading = false;
        })
    },

  },
  mounted() {
    this.getBeceSchoolDistribution();
  },
};
</script>

<style scoped>
    .widget-numbers{
        font-size: 16px;
    }
    .other-txt{
        font-size: 10px;
    }
    td{
        font-size: 16px;
    }
</style>
