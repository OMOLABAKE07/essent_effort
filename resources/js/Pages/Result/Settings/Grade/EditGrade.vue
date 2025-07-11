<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setGradeLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="UpdateGrade">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Maximum Mark</span>
              </div>
              <input type="text" class="form-control" v-model="form.max_score">
              <has-error :form="form" field="max"></has-error>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Minimum Mark</span>
              </div>
                <input type="text" class="form-control" v-model="form.min_score">
              <has-error :form="form" field="min"></has-error>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Grade</span>
                </div>
                <input type="text" v-model="form.grade" :class="{ 'is-invalid': form.errors.has('grade') }" class="form-control">
                <has-error :form="form" field="grade"></has-error>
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

          <div class="col-sm-12 mb-3">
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
    grade: Object,
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Edit Grade",
    };
  },
  data() {
    return {
      form: new Form(this.grade),
      setGradeLoading: false,
      sesterms: [],

    };
  },
  methods: {
    UpdateGrade() {
      this.setGradeLoading = true;
      this.form
        .post(route('result.admin.setup.grade.update'))
        .then(({ data }) => {
          this.setGradeLoading = false;
          toastr["success"]("Result Grade updated successfully",
            "Success"
          );
          this.$emit("gradeUpdated");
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
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {
                this.sesterms = res.data.sesterm;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.setGradeLoading = false;
            });
        },
    closeMe() {
      this.my_modal.hide("edit-grade");
    },
  },
  mounted: function () {
    //   this.getAllSesTerm()
  },
};
</script>
<style scoped>
</style>
