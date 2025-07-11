<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="save" enctype="multipart/form-data">
      <div class="card">
        <div class="card-body shadow-none">
          <div class="row">
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Name</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.school_name"
                  required
                />
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">From Year</span>
                </div>
                <input
                  type="date"
                  class="form-control"
                  v-model="form.from_year"
                  required
                />
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">To Year</span>
                </div>
                <input
                  type="date"
                  class="form-control"
                  v-model="form.to_year"
                  required
                />
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-append">
                  <div class="input-group-text">Educational Level</div>
                </div>
                <select
                  name=""
                  v-model="form.education_level"
                  class="form-control custom-select"
                >
                  <option value="">--select level--</option>
                  <option value="Basic School">Basic School</option>
                  <!-- <option value="Secondary School">Secondary School</option> -->
                  <option value="Tetiary Institution">
                    Tetiary Institution
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-append">
                  <div class="input-group-text">School Type</div>
                </div>
                <select
                  name=""
                  v-model="form.sch_type"
                  class="form-control custom-select"
                  @change="
                    getCert();
                    getGrade();
                  "
                >
                  <option value="">--select school type--</option>
                  <option
                    value="Primary School"
                    v-if="form.education_level == 'Basic School'"
                  >
                    Primary School
                  </option>
                  <option
                    value="Secondary School"
                    v-if="form.education_level == 'Basic School'"
                  >
                    Secondary School
                  </option>
                  <option
                    value="Polythecnic"
                    v-if="form.education_level == 'Tetiary Institution'"
                  >
                    Polythecnic
                  </option>
                  <option
                    value="University"
                    v-if="form.education_level == 'Tetiary Institution'"
                  >
                    University
                  </option>
                  <option
                    value="College Of Education"
                    v-if="form.education_level == 'Tetiary Institution'"
                  >
                    College Of Education
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-append">
                  <div class="input-group-text">Qualification</div>
                </div>
                <select
                  name=""
                  v-model="form.qualification"
                  class="form-control custom-select"
                  required
                  @change="getGrade()"
                >
                  <option value="">--select qualification--</option>
                  <option
                    v-for="(c, i) in certificates"
                    :key="i"
                    :value="c.qualification"
                  >
                    {{ c.qualification }}
                  </option>
                  <!-- <option value="SSCE" v-if="form.sch_type == 'Basic School'">Primary School Leaving Certificate</option>
								<option value="SSCE" v-if="form.sch_type == 'Basic School'">SSCE</option>
								<option value="NCE" v-if="form.sch_type == 'Tetiary Institution'">NCE</option>
								<option value="University BSC/ed" v-if="form.sch_type == 'Tetiary Institution'">University</option>
								<option value="POLY" v-if="form.sch_type == 'Tetiary Institution'">POLY</option> -->
                </select>
              </div>
            </div>
            <div
              class="col-md-12 mt-3"
              v-if="form.education_level == 'Tetiary Institution'"
            >
              <div class="input-group">
                <div class="input-group-append">
                  <div class="input-group-text">Grade</div>
                </div>
                <select
                  name=""
                  v-model="form.grade"
                  class="form-control custom-select"
                  required
                >
                  <option value="">--select grade--</option>
                  <option
                    v-if="form.education_level == 'Tetiary Institution'"
                    v-for="(g, i) in grades"
                    :key="i"
                    :value="g.grade"
                  >
                    {{ g.grade }}
                  </option>
                </select>
              </div>
            </div>
            <div
              class="col-md-12 mt-3"
              v-if="form.education_level == 'Tetiary Institution'"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Specialization</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.specialization"
                  required
                />
              </div>
            </div>
          </div>
        </div>
        <div class="d-block text-right card-footer">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closeMe"
          >
            Cancel
          </button>
          <button type="submit" class="btn btn-primary btn-sm">Submit</button>
        </div>
      </div>
    </form>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ImageUpload,
  },
  props: ["current_user_id", "my_modal", "details"],
  data() {
    return {
      loading: false,
      form: {
        user_id:this.current_user_id
      },
      schoolcode: "",
      user: { state_of_origin: "" },
      states: [],
      data: {},
      sessionActive: {},
      getLgaLoading: false,
      lgas: [],
      classes: [],
      originalData: {
        userRecords: { class_programme_id: "", class_name: "" },
        relatedClassess: [],
      },
      errorMessage: {},
      state_lgas: {},
      classes: {},
      p_state_lgas: {},
      allStates: {},
      filters: {
        state_id: "",
      },

      qual: [
        { sch_attended: "College Of Education", grade: "Distinction" },
        { sch_attended: "College Of Education", grade: "Credit" },
        { sch_attended: "College Of Education", grade: "Merit" },
        { sch_attended: "College Of Education", grade: "Pass" },
        { sch_attended: "University", grade: "First Class" },
        {
          sch_attended: "University",
          grade: "Second Class Honours (Upper Division)",
        },
        {
          sch_attended: "University",
          grade: "Second Class Honours (Lower Division)",
        },
        { sch_attended: "University", grade: "Third Class Honours" },
        { sch_attended: "University", grade: "Pass degree" },
        { sch_attended: "Polythecnic", grade: "Distinction" },
        { sch_attended: "Polythecnic", grade: "Upper Credit" },
        { sch_attended: "Polythecnic", grade: "Lower Credit " },
        { sch_attended: "Polythecnic", grade: "Pass" },
      ],

      cert: [
        {
          sch_attended: "Primary School",
          qualification: "Primary School Leaving Certificate",
        },
        { sch_attended: "Secondary School", qualification: "SSCE" },
        { sch_attended: "Polythecnic", qualification: "ND" },
        { sch_attended: "Polythecnic", qualification: "HND" },
        { sch_attended: "University", qualification: "BSc(Hons)" },
        { sch_attended: "University", qualification: "B.Ed" },
        { sch_attended: "University", qualification: "BSc(Ed)" },
        { sch_attended: "University", qualification: "MSc" },
        { sch_attended: "University", qualification: "M.Ed" },
        { sch_attended: "University", qualification: "PGD" },
        { sch_attended: "University", qualification: "PhD" },
        { sch_attended: "University", qualification: "Others" },
        { sch_attended: "College Of Education", qualification: "NCE" },
        // {"sch_attended" : "POLY", "certificate" : "Upper Credit"},
        // {"sch_attended" : "POLY", "certificate" : "Lower Credit "},
        // {"sch_attended" : "POLY", "certificate" : "Pass"},
      ],

      grades: [],
      certificates: [],
    };
  },
  methods: {
    getCert() {
      this.certificates = this.cert.filter(
        (c) => c.sch_attended == this.form.sch_type
      );
    },
    getGrade() {
		if (this.form.sch_type == "University" && (this.form.qualification == 'PGD' ||  this.form.qualification == 'MSc'|| this.form.qualification == 'M.Ed'|| this.form.qualification == 'PhD') ) {
			var qual = [{ sch_attended: "University", grade: "Distinction" },
					{ sch_attended: "University", grade: "Credit" },
					{ sch_attended: "University", grade: "Merit" },
					{ sch_attended: "University", grade: "Pass" }];
			return this.grades = qual.filter(
				(q) => q.sch_attended == "University"
			);
		}else{
			return this.grades = this.qual.filter(
				(q) => q.sch_attended == this.form.sch_type
			);
		}
    },
    closeMe() {
      this.$bvModal.hide("add-qualification");
    },
    save() {
      // return console.log(this.form);
      this.loading = true;
      axios
        .post(this.route("ogun_teach.admin.add-qualification"), this.form)
        .then((res) => {
          toastr.success("Action successful");
          this.closeMe();
        })
        .catch((err) => {
          this.$swal(
            "Error",
            "Something went wrong, please try again later ",
            "error"
          );
        })
        .finally(() => {
          this.$emit("fetch");
          this.closeMe();
          this.loading = false;
        });
    },
  },

  mounted() {},
};
</script>
