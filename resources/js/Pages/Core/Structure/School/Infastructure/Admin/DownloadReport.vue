<template>
  <div class="card">
    <div class="card-header-tab card-header">
      <div
        class="
          card-header-title
          font-size-lg
          text-capitalize
          font-weight-normal
        "
      >
        <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
        Download Schools Infrastructure Info
      </div>
    </div>
    <div class="card-body">
      <div class="text-center alert alert-info shadow-sm">
        <h5>
          OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA
        </h5>
        <h5>DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS</h5>
        <h5>SCHOOL INFRASTRUCTURES DATA</h5>
        <p>
          <strong
            >Filter below to download infrastructure data for schools</strong
          >
        </p>
      </div>
      <div class="row mb-3 px-4 my-4">
        <div class="col-md-3 mb-2">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session Term</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.session_term_id"
            >
              <option value="">--select--</option>
              <option
                v-for="item in session_term"
                :key="item.id"
                :value="item.id"
              >
                {{ item.session_name }} {{ item.term_name }}
              </option>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">LGA</span>
            </div>
            <select class="form-control custom-select" v-model="filters.lga">
              <option value="">-- choose one --</option>
              <option
                v-for="(lg, index) in localGovt"
                :key="index"
                :value="lg.id"
              >
                {{ lg.lganame }}
              </option>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.school_type_id"
              @change="
                getPaginatedSchools(filters);
                getAnalytics(filters);
              "
            >
              <option value="">-- choose type --</option>
              <option
                v-for="(typ, index) in school_type"
                :key="index"
                :value="typ.id"
              >
                {{ typ.type }}
              </option>
            </select>
          </div>
        </div>
      </div>
      <div class="table-responsive-sm">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="container text-center">
          <button
            v-if="
              filters.session_term_id != null ||
              filters.session_term_id != '' ||
              filters.lga != null
            "
            type="button"
            class="btn btn-lg btn-success"
            @click="downloadExcel"
          >
            DOWNLOAD INFRASTRUCTURE INFO
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    VueElementLoading,
  },
  data: () => ({
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    filters: {},
    loading: false,
    session_term: {},
  }),
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    downloadExcel() {
      if (
        this.filters.session_term_id == null ||
        this.filters.session_term_id == ""
      ) {
        return toastr.error("You need to select a session term to continue");
      }
      this.loading = true;
      axios({
        url: this.route(
          "core.structure.school.infrastructure.admin.downloadExcel"
        ),
        method: "post",
        data: {
          filters: this.filters,
        },
        responseType: "blob",
      })
        .then((response) => {
          this.loading = false;

          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "school_infrastructure.xlsx");
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          this.loading = false;

          if (err.response.status == 405) {
            return toastr.error(
              "School Infrastructure has not been set for this school"
            );
          }
          toastr.error(err.response.data.message);
        })
        .finally(() => (this.loading = false));
    },
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSessionTerm();
    this.getSchoolType();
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

.widget-content-right .badge-warning {
  background-color: #c5931a !important;
}
</style>

