<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setGradeLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createGrade">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Session/Term</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.sesterm">
                      <option value="">-- Select Session/Term --</option>
                      <option v-for="st in sesterms" :value="st.id" :key="st.id">{{st.session_name + " " + st.term_name}}</option>
                  </select>
                  <has-error :form="form" field="sesterm"></has-error>
              </div>
          </div>
          <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Division</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.division_id">
                    <option value="">-- Select Division --</option>
                    <option v-for="division in divisions" :key="division.id" :value="division.id">
                      {{ division.name }}
                    </option>
                  </select>
              </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Maximum Mark</span>
              </div>
              <input type="text" class="form-control" v-model="form.max">
              <has-error :form="form" field="max"></has-error>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Minimum Mark</span>
              </div>
                <input type="text" class="form-control" v-model="form.min">
              <has-error :form="form" field="min"></has-error>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Grade</span>
                </div>
                <input type="text" v-model="form.grade" :class="{ 'is-invalid': form.errors.has('grade') }" class="form-control">
                </div>
          </div>
          <div class="col-sm-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Grade Point</span>
                </div>
                <input type="number" v-model="form.point" :class="{ 'is-invalid': form.errors.has('point') }" class="form-control">
                <has-error :form="form" field="point"></has-error>
                </div>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Remark</span>
              </div>
                <input type="text" class="form-control" v-model="form.remark" :placeholder="'Good'">
              <has-error :form="form" field="remark"></has-error>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Set Grade",
    };
  },
  data() {
    return {
      form: new Form({
        max: "",
        min: "",
        grade: "",
        remark:"",
        division_id:"",
        sesterm: "",
        point:1,
      }),
      setGradeLoading: true,
      sesterms: [],
      divisions:{},
      subschid: this.$cookies.get("current_sub_school"),

    };
  },
  methods: {
    createGrade() {
      this.setGradeLoading = true;
      this.form
        .post(route('result.admin.setup.grade.create'))
        .then(({ data }) => {
          this.setGradeLoading = false;
          toastr["success"]("Result Grade created successfully",
            "Success"
          );
          this.$emit("gradeCreated");
          this.closeMe();
        })
        .catch((err) => {
          this.setGradeLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Result Grade"]),
            "error"
          );
        });
    },
     getAllSesTerm(){
            this.setGradeLoading = true;
            axios
            .get(route("api.get_session_term"))
            .then(res => {
                this.sesterms = res.data.data;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.setGradeLoading = false;
            });
      },
      getAllDivisions() {
        this.setGradeLoading = true;
        axios
          .get(route("api.divisions"))
          .then((res) => {
            this.divisions = res.data.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.setGradeLoading = false;
          });
      },
    closeMe() {
      this.my_modal.hide("set-grade");
    },
  },
  mounted: function () {
      this.getAllSesTerm()
      this.getAllDivisions()
  },
};
</script>
<style scoped>
</style>
