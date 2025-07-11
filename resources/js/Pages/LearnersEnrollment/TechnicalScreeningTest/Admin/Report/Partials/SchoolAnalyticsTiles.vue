<template>
  <div>
    <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />

        <div class="col my-3">
            <button class="btn btn-primary btn-block" @click="$bvModal.show('apply');">
                Applications by Flagship Schools
           </button>
        </div>
    </div>
    <div class="card">
        <div class="row mb-3">
            <div class="col">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-primary text-white">
                            <th></th>
                            <th>Male</th>
                            <th>Female</th>
                            <th>Total</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Public</td>
                                <td>18,989</td>
                                <td>18,989</td>
                                <td>18,989</td>
                            </tr>
                            <tr>
                                <td>Private</td>
                                <td>18,989</td>
                                <td>18,989</td>
                                <td>18,989</td>
                            </tr>
                            <tr>
                                <td>Outside State</td>
                                <td>18,989</td>
                                <td>18,989</td>
                                <td>18,989</td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td>18,989</td>
                                <td>18,989</td>
                                <td>18,989</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <b-modal
      id="apply"
      size="lg"
      hide-footer
      :title="'Application into Flagship Schools '"
    >
    </b-modal>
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

<style>

</style>
