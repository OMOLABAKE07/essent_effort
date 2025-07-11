<template>
  <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover table-centered">
                <thead>
                    <tr>
                        <th style="vertical-align: middle" rowspan="2" class="text-center" width="30%">LGA</th>
                        <th class="text-center text-white bg-info" colspan="2">PRIMARY SCHOOL</th>
                        <th class="text-center text-white bg-primary" colspan="2">JUNIOR SECONDARY SCHOOL</th>
                        <th class="text-center text-white bg-warning" colspan="2">SENIOR SECONDARY SCHOOL</th>
                        <th class="text-center text-white bg-alternate" colspan="2">COMBINED SECONDARY SCHOOL</th>
                        <th class="text-center text-white bg-dark" style="vertical-align: middle" rowspan="2">TOTAL</th>
                    </tr>
                    <tr>
                        <th class="text-center text-success">PRV.</th>
                        <th class="text-center">PUB.</th>
                        <th class="text-center text-success">PRV.</th>
                        <th class="text-center">PUB.</th>
                        <th class="text-center text-success">PRV.</th>
                        <th class="text-center">PUB.</th>
                        <th class="text-center text-success">PRV.</th>
                        <th class="text-center">PUB.</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(ana) in lgaAnalytics" :key="ana.id">
                        <td class="font-weight-bold text-uppercase pl-3">{{ana.lganame}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_PRY_PRI ? ana.lgaAnalytics[0].TOTAL_PRY_PRI : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_PRY_PUB ? ana.lgaAnalytics[0].TOTAL_PRY_PUB : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_JSS_PRI ? ana.lgaAnalytics[0].TOTAL_JSS_PRI : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_JSS_PUB ? ana.lgaAnalytics[0].TOTAL_JSS_PUB : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_SSS_PRI ? ana.lgaAnalytics[0].TOTAL_SSS_PRI : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_SSS_PUB ? ana.lgaAnalytics[0].TOTAL_SSS_PUB : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_COMB_PRI ? ana.lgaAnalytics[0].TOTAL_COMB_PRI : 0}}</td>
                        <td class="text-center">{{ana.lgaAnalytics[0].TOTAL_COMB_PUB ? ana.lgaAnalytics[0].TOTAL_COMB_PUB : 0}}</td>
                        <td class="text-center text-alternate font-weight-bold">{{ana.lgaAnalytics[0].TOTAL_STUDENTS}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    filter: Object,
  },
  components: {
    VueElementLoading,
  },
  mounted() {
      this.get_lga_reg_data()
  },
  data() {
      return {
          loading: false,
          lgaAnalytics: {}
      }
  },
  methods: {
    get_lga_reg_data(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route("core.structure.school.admin.registration.lga.report");
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.lgaAnalytics = res.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    closeModal() {
      this.my_modal.hide("lga-analysis");
    },
  },
};
</script>
