<template :key="refreshKey">
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createLvl">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="col-md-12 text-right mb-3">
              <button class="btn btn-alternate" @click="addLvl()" type="button">
                Add More
              </button>
            </div>

            <div class="col-sm-12 mb-3 mt-3" v-for="(lvl, i) in qualification.levels" :key="i">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Level</span>
                </div>
                <input type="text" class="form-control" v-model="lvl[`lvl-${i}`]" required />
                <div class="input-group-append" v-if="(i > 0) || (i == 0 && lvl[`lvl-${i}`])">
                  <button type="button" class="btn btn-outline-danger"
                    @click="removeQualificationlvl(qualification, i)">
                    <i class="fa fa-trash"></i>
                  </button>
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
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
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
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: ["my_modal", "qualification", "selected", "edit"],
  data() {
    return {
      loading: false,
      filters: {},
      newQualification: "",
      errorMessage: {},
      refreshKey: 0
    };
  },
  methods: {
    addLvl() {
      this.qualification?.levels.push({});
    },
    createLvl() {
      toastr.success("Qualification Level added successfully");


      axios
        .post(
          route("ogsq.skill_area.add_qualification_level", { id: qua.id }),
          {
            qualification: this.qualification
          }
        )
        .then((res) => {
          toastr.success("Level deleted successfully");
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.refreshKey += 1;
        });
      this.$emit("qualificationLvl", this.qualification);

      this.closeMe();
    },
    closeMe() {
      this.my_modal.hide("create-skill_lvl" + this.selected);
      this.$emit("qualificationLvl", this.qualification);
    },
    removeQualificationlvl(qua, idx) {

      if (idx == 0) {
        qua.levels[0] = '';
      }
      this.$swal({
        icon: "info",
        title: "Are you Sure you want to delete?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, I Dont!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          this.qualification.levels.splice(idx, 1);
          axios
            .post(
              route("ogsq.skill_area.delete_qualification_level", { id: qua.id }),
              {
                idx: idx
              }
            )
            .then((res) => {
              toastr.success("Level deleted successfully");
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
            })
            .finally(() => {
              this.loading = false;
              this.refreshKey += 1;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted() {
    if (this.edit && Array.isArray(this.qualification.levels)) {
      if (typeof this.qualification.levels[0] !== "object") {
        this.qualification.levels = this.qualification.levels.map(
          (level, index) => ({ [`lvl-${index}`]: level })
        );
      }
    } else {
      this.qualification.levels = [{}];
    }
  },
};
</script>