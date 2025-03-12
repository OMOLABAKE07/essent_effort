<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="save" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info">
          <p>
            <strong>Important Information.</strong> Carefully check the schools
            you are selecting. Duplicate entry for schools could cause an
            unexpected result , therefore please select schools Carefully and
            cross-check before uploading.
          </p>

          <div class="alert alert-danger shadow-sm" v-if="statusCode == 400">
            <h3>
              School{{ duplicateEntries.length > 1 ? "s" : "" }} already exist
            </h3>
            <ul>
              <li v-for="(d, i) in duplicateEntries" :key="i">
                {{ d.school_name }}
              </li>
            </ul>
          </div>
        </div>

        <div class="alert alert-danger shadow-sm" v-if="statusCode == 500">
          <p>
            <b>One</b> or <b>more</b> schools have already been added. Please
            check the uploaded schools and try again
          </p>
        </div>
        <!-- <div class="row">
          <div class="col-md-12"> -->
        <div class="d-flex justify-content-between" style="margin-left: 200px">
          <div class="col-md-2">
            <h5 class="text-muted"><b>LGA</b></h5>
          </div>
          <div class="col-md-4">
            <h5 class="text-muted"><b>Public</b></h5>
          </div>
          <div class="col-md-4">
            <h5 class="text-muted"><b>Private</b></h5>
          </div>
        </div>
        <!-- </div>
        </div> -->
        <div class="row">
          <div class="col-12 mb-3">
            <div class="row">
              <div class="col-4 mb-2">
                <div class="input-group">
                  <div class="input-group-append">
                    <div class="input-group-text">L.G.A</div>
                  </div>
                  <select
                    id="lgaone"
                    v-model="lga.lga1"
                    class="form-control custom-select input-select"
                  >
                    <option value="">select</option>
                    <option v-for="(dt, i) in lgas" :value="dt.id" :key="i">
                      {{ dt.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-6 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading1">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch1']['id']"
                        id="one"
                      >
                        <option value="">select</option>
                        <option
                          v-for="(dt, i) in sec_school1"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-6 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading1">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch1_pr']['id']"
                        id="two"
                      >
                        <option value="">select</option>
                        <option
                          v-for="(dt, i) in sec_private_school1"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4 mb-2">
                <div class="input-group">
                  <div class="input-group-append">
                    <div class="input-group-text">L.G.A</div>
                  </div>
                  <select
                    id="lgatwo"
                    v-model="lga.lga2"
                    class="form-control custom-select input-select"
                  >
                    <option value="">select</option>
                    <option v-for="(dt, i) in lgas" :value="dt.id" :key="i">
                      {{ dt.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-6 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading2">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch2']['id']"
                        id="one"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_school2"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-6 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading2">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch2_pr']['id']"
                        id="two"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_private_school2"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4 mb-2">
                <div class="input-group">
                  <div class="input-group-append">
                    <div class="input-group-text">L.G.A</div>
                  </div>
                  <select
                    id="lgathree"
                    v-model="lga.lga3"
                    class="form-control custom-select input-select"
                  >
                    <option value="">select</option>
                    <option v-for="(dt, i) in lgas" :value="dt.id" :key="i">
                      {{ dt.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8 mb-2">
                <div class="row">
                  <div class="col-6">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading3">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch3']['id']"
                        id="one"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_school3"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-6 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading3">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch3_pr']['id']"
                        id="two"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_private_school3"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4 mb-2">
                <div class="input-group">
                  <div class="input-group-append">
                    <div class="input-group-text">L.G.A</div>
                  </div>
                  <select
                    id="lgafour"
                    v-model="lga.lga4"
                    class="form-control custom-select input-select"
                  >
                    <option value="">select</option>
                    <option v-for="(dt, i) in lgas" :value="dt.id" :key="i">
                      {{ dt.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8 mb-2">
                <div class="row">
                  <div class="col-6">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading4">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch4']['id']"
                        id="one"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_school4"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading4">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch4_pr']['id']"
                        id="two"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_private_school4"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4 mb-2">
                <div class="input-group">
                  <div class="input-group-append">
                    <div class="input-group-text">L.G.A</div>
                  </div>
                  <select
                    id="lgafive"
                    v-model="lga.lga5"
                    class="form-control custom-select input-select"
                  >
                    <option value="">select</option>
                    <option v-for="(dt, i) in lgas" :value="dt.id" :key="i">
                      {{ dt.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8 mb-2">
                <div class="row">
                  <div class="col-6">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading5">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch5']['id']"
                        id="one"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_school5"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text" v-if="!loading5">
                          Sec. School
                        </div>
                        <div class="input-group-text" v-else>
                          <i class="fa fa-spinner fa-spin"></i>
                        </div>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select input-select"
                        v-model="form['sch5_pr']['id']"
                        id="two"
                      >
                        <option value="">select</option>

                        <option
                          v-for="(dt, i) in sec_private_school5"
                          :value="dt.id"
                          :key="i"
                        >
                          {{ dt.school_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Create</button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
  components: {
    VueElementLoading,
  },
  props: ["current", "my_modal", "lgas"],
  data() {
    return {
      loading: false,
      form: {
        sch1: { id: "", placement_id: null },
        sch2: { id: "", placement_id: null },
        sch3: { id: "", placement_id: null },
        sch4: { id: "", placement_id: null },
        sch5: { id: "", placement_id: null },

        sch1_pr: { id: "", placement_id: null },
        sch2_pr: { id: "", placement_id: null },
        sch3_pr: { id: "", placement_id: null },
        sch4_pr: { id: "", placement_id: null },
        sch5_pr: { id: "", placement_id: null },
      },
      loading1: false,
      loading2: false,
      loading3: false,
      loading4: false,
      loading5: false,
      secSchools: [],
      duplicateEntries: [],
      dynamicKeys: [],
      statusCode: 405,
      sec_school: [],
      lgaIds: [],
      lga: {
        lga1: "",
        lga2: "",
        lga3: "",
        lga4: "",
        lga5: "",
      },
      sec_school1: [],
      sec_school2: [],
      sec_school3: [],
      sec_school4: [],
      sec_school5: [],
      sec_private_school1: [],
      sec_private_school2: [],
      sec_private_school3: [],
      sec_private_school4: [],
      sec_private_school5: [],
    };
  },
  watch: {
    "lga.lga1": {
      handler: function (val) {
        this.lgaSchools1(val);
      },
    },

    "lga.lga2": {
      handler: function (val) {
        this.lgaSchools2(val);
      },
    },
    "lga.lga3": {
      handler: function (val) {
        this.lgaSchools3(val);
      },
    },
    "lga.lga4": {
      handler: function (val) {
        this.lgaSchools4(val);
      },
    },
    "lga.lga5": {
      handler: function (val) {
        this.lgaSchools5(val);
      },
    },
  },
  methods: {
    closeMe() {
      this.my_modal.hide("add");
    },
    save() {
      let sec_schools_ids = [];

      if (this.form.sch1.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch1.id),
          placement_id: this.form.sch1.placement_id,
        });
      }
      if (this.form.sch1_pr.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch1_pr.id),
          placement_id: this.form.sch1_pr.placement_id,
        });
      }
      if (this.form.sch2.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch2.id),
          placement_id: this.form.sch2.placement_id,
        });
      }
      if (this.form.sch2_pr.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch2_pr.id),
          placement_id: this.form.sch2_pr.placement_id,
        });
      }
      if (this.form.sch3.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch3.id),
          placement_id: this.form.sch3.placement_id,
        });
      }
      if (this.form.sch3_pr.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch3_pr.id),
          placement_id: this.form.sch3_pr.placement_id,
        });
      }
      if (this.form.sch4.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch4.id),
          placement_id: this.form.sch4.placement_id,
        });
      }
      if (this.form.sch4_pr.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch4_pr.id),
          placement_id: this.form.sch4_pr.placement_id,
        });
      }

      if (this.form.sch5.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch5.id),
          placement_id: this.form.sch5.placement_id,
        });
      }
      if (this.form.sch5_pr.id != "") {
        sec_schools_ids.push({
          id: Number(this.form.sch5_pr.id),
          placement_id: this.form.sch5_pr.placement_id,
        });
      }

      if (!sec_schools_ids.length) {
        return toastr.error("You need to select at least one school");
      }
      if (sec_schools_ids.length) {
        let uniqueArr = [...new Set(sec_schools_ids.map((item) => item.id))];
        this.duplicateEntries.length = 0;
        uniqueArr.forEach((item) => {
          let count = 0;
          sec_schools_ids.forEach((it) => {
            if (it.id == item) {
              count++;
            }
          });
          if (count > 1) {
            this.duplicateEntries.push(
              this.sec_school1.find((el) => el.id == item)
            );
          }
          // if (count > 1) {
          //   this.duplicateEntries.push(
          //     this.sec_private_school1.find((el) => el.id == item)
          //   );
          // }
        });
        if (this.duplicateEntries.length) {
          this.statusCode = 400;
          toastr.error("Duplicate entry detected");
          return;
        }
      }
      let payload = {
        pry_id: this.current.id,
        sec_schools_ids,
      };
      this.loading = true;
      this.duplicateEntries.length = 0;

      axios
        .post(
          this.route(
            "learners_enrollment.learner_placement.admin.catchment_area.create"
          ),
          payload
        )
        .then((res) => {
          this.$emit("created");
          this.closeMe();
          toastr.success("Added successfully");
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;

          if (err.response.status == 400) {
            err.response.data.forEach((element) => {
              this.duplicateEntries.push(element.school);
            });
            return (this.statusCode = 400);
          }
          if (err.response.status == 405) {
            this.duplicateEntries = err.response.data;
            return toastr.error("Duplicate entry detected");
          }
          if (err.response.status == 500) {
            this.statusCode = 500;
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    lgaSchools1(lgaid) {
      this.loading1 = true;
      axios
        .post(this.route("placements.admin.all-secondary"), { lgaid })
        .then((res) => {
          // this.sec_school1 = res.data;
          this.sec_school1 = res.data.filter(
            (school) => school.school_category === "public"
          );
          this.sec_private_school1 = res.data.filter(
            (school) =>
              school.school_category === "aprivate" ||
              school.school_category === "uprivate"
          );
          this.loading1 = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading1 = false;
        })
        .finally(() => {
          this.loading1 = false;
        });
    },
    lgaSchools2(lgaid) {
      this.loading2 = true;
      axios
        .post(this.route("placements.admin.all-secondary"), {
          lgaid,
          pry_sch_id: this.current.id,
        })
        .then((res) => {
          this.sec_school2 = res.data.filter(
            (school) => school.school_category === "public"
          );
          this.sec_private_school2 = res.data.filter(
            (school) =>
              school.school_category === "aprivate" ||
              school.school_category === "uprivate"
          );
          this.loading2 = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading2 = false;
        })
        .finally(() => {
          this.loading2 = false;
        });
    },
    lgaSchools3(lgaid) {
      this.loading3 = true;
      axios
        .post(this.route("placements.admin.all-secondary"), { lgaid })
        .then((res) => {
          this.sec_school3 = res.data.filter(
            (school) => school.school_category === "public"
          );
          this.sec_private_school3 = res.data.filter(
            (school) =>
              school.school_category === "uprivate" ||
              school.school_category === "aprivate"
          );
          this.loading3 = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading3 = false;
        })
        .finally(() => {
          this.loading3 = false;
        });
    },
    lgaSchools4(lgaid) {
      this.loading4 = true;
      axios
        .post(this.route("placements.admin.all-secondary"), { lgaid })
        .then((res) => {
          this.sec_school4 = res.data.filter(
            (school) => school.school_category === "public"
          );
          this.sec_private_school4 = res.data.filter(
            (school) =>
              school.school_category === "uprivate" ||
              school.school_category === "aprivate"
          );
          this.loading4 = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading4 = false;
        })
        .finally(() => {
          this.loading4 = false;
        });
    },
    lgaSchools5(lgaid) {
      this.loading5 = true;

      axios
        .post(this.route("placements.admin.all-secondary"), { lgaid })
        .then((res) => {
          this.sec_school5 = res.data.filter(
            (school) => school.school_category === "public"
          );
          this.sec_private_school5 = res.data.filter(
            (school) =>
              school.school_category === "aprivate" ||
              school.sch1_category === "uprivate"
          );
          this.loading5 = false;
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
          this.loading5 = false;
        })
        .finally(() => {
          this.loading5 = false;
        });
    },
  },

  mounted() {
    // console.log(this.current.catchment_seconadry_schools);
    this.lga.lga1 = this.current.lga.id;
    this.lga.lga2 = this.current.lga.id;
    this.lga.lga3 = this.current.lga.id;
    this.lga.lga4 = this.current.lga.id;
    this.lga.lga5 = this.current.lga.id;

    if (this.current.catchment_seconadry_schools.length) {
      this.current.catchment_seconadry_schools.forEach((item, i) => {
        this.form[`sch${i + 1}`] = {
          id: item.id,
          placement_id: item.id,
        };
        this.lga[`lga${i + 1}`] = item.state_lga_id;
      });
    }
  },
};
</script>

<style>
</style>
