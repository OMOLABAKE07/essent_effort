<template>
  <div class="">
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <div class="row">
      <div
        class="col-md-3"
        v-for="(adm, index) in admissions.admissions"
        :key="index"
      >
        <inertia-link :href="geturl(adm.apptype_id)">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">
                    {{ admissions.stdCount[adm.admission_name] }}
                  </h2>
                  <span class="text-primary font-weight-bold">{{
                    adm.apptype_name
                  }}</span
                  ><br />
                  <span class="text-primary">{{ adm.admission_name }}</span>
                  <br />
                  <span
                    class="badge badge-primary"
                    v-if="adm.apply_status == 'active'"
                    >Open</span
                  >
                  <span class="badge badge-danger" v-else>Closed</span>
                </div>
              </div>
            </div>
          </div>
        </inertia-link>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    VueElementLoading,
    PageTitle,
  },
  data: () => ({
    admissions: {},
    heading: "Student Transfer",
    subheading: "",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    school_type_id: "",
    loading: false,
  }),

  methods: {
    geturl(id) {
      if (id == 6) return "/admission/transfer_placement/school_transfer";
      if (id == 3) return "/admission/transfer_placement/special_placement";

      if (id == 4) return "/admission/transfer_placement/relocation";
      if (id == 8)
        return "/admission/transfer_placement/school_transfer/private";

      return "/admission/client/ce";
    },
    getAllAdmissions() {
      this.loading = true;
      axios
        .get(route("admission.all-admission-student"))
        .then((res) => {
          this.admissions = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAllAdmissions();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
#chart-select {
  width: 38% !important;
  margin-left: 20%;
  display: inline;
}
</style>
