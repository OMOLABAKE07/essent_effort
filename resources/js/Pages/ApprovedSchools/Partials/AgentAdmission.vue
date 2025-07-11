<template>
  <div class="">
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
    />
    <div class="row">
        <div class="col-md-4 mt-4 mb-5">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Session</span>
                </div>
                <select
                    class="form-control custom-select"
                    v-model="filters.session_id"
                >
                    <option value="">--select--</option>
                    <option
                        v-for="item in session"
                        :key="item.id"
                        :value="item.id"
                    >
                        {{ item.session_name }}
                    </option>
                </select>
            </div>
        </div>
    </div>
    <div class="row" v-if="admissions.admissions.length">
      <div
        class="col-md-3"
        v-for="(adm, index) in admissions.admissions"
        :key="index"
      >
        <inertia-link
          :href="geturl(adm.apptype_id)"
        >
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">
                    {{ admissions.stdCount[adm.admission_name] }}
                  </h2>
                  <span class="text-primary font-weight-bold"
                    >{{ adm.session.session_name }} -
                    {{ adm.apptype_name }}</span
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
    <div class="row" v-else>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <h4><b>No Admissions set for selected session</b></h4>
            </div>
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
    admissions: {},
    school_type_id: "",
    loading: false,
    session: {},
    filters: {
        session_id: '',
    },
  }),

  methods: {
    geturl(id) {
      if (id == 6) return "/admission/transfer_placement/school_transfer";
      if (id == 3) return "/admission/transfer_placement/special_placement";

      if (id == 4) return "/admission/transfer_placement/relocation";

      return "/admission/client/ce";
    },
    getAllAdmissions() {
      this.loading = true;
      axios
        .get(route("admission.all-admission", {session_id: this.filters.session_id}))
        .then((res) => {
          this.admissions = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.session_id = this.$page.props.active_session.session.id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAllAdmissions();
    this.getAllSession();
  },
  watch: {
    'filters.session_id': function () {
        this.getAllAdmissions()
    }
  }
};
</script>

<style>
#chart-select {
  width: 38% !important;
  margin-left: 20%;
  display: inline;
}
</style>
