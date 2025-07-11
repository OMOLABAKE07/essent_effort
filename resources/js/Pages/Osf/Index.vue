<template>
  <div class="my-wrapper bg-plum-plate bg-animation">
    <div class="container">
      <transition name="fade" mode="out-in">
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card p-0">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6 " style="text-transform:uppercase;"> </i>
                  <!-- SCHOOL ALUMNI REGISTRATION FORM -->
                </div>
              </div>
              <div class="card-body">
                
                <div class="row mb-3">
                  <div class="col-sm-1">
                      <div class="logo">
                        <img
                          src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                          alt=""
                          height="120px"
                        />
                      </div>
                    </div>
                    <div class="col-sm-11">
                      <div class="first-text text-center">
                        <h3 style="color: green; font-weight: bold">
                          MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                        </h3>
                        <p class="others">Ogun Skills Fund (Request for Proposal)</p>
                      </div>
                    </div>
                </div>
                <section>
                  <div class="row">
            <div class="col-md-12">
              <p>
            Ogun state government hereby wishes to inform the general public, 
            that it is accepting proposals from eligible public and 
            private providers to participate in its 2022 program 
            through the newly established Ogun State Skills Fund (OSF).
          </p>
          <p>
            A press release signed by the State Commissioner for Education, 
            Science and Technology, Prof. Abayomi Arigbabu explained that the 
            challenge fund for training will be competitively accessible 
            to all public, private training institutions, community 
            based and non-formal training providers operating 
            in the state that fulfill defined eligibility criteria.
          </p>
          <p>
            According to the release proposals will be accepted for the following programme:
            <br/>
            <ol>
              <li>Skill for employment and self-employment 2022</li>
              <li>Functional literacy skills 2022</li>
              <li>Entrepreneurship 2022</li>
            </ol>
          </p>
          <p>
            Interested organizations are to visit the Office of the Ogun State Skills Fund located at the Ogun Tech Hub, Kobape Road, or email ogunskillsfund22@gmail.com or visit the Ogun State website.
          </p>
          <p>
            Submission of proposals ends on the 8th April 2022
            <br/>
            <br/>
            Thank you<br/><br/>

            <b>Prof. Abayomi Arigbabu</b><br/>
            Hon. State Commissioner for<br/> 
            Education Science and Technology

          </p>
            </div>
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4">
                  <a href="docs/Functional_Literacy_Skills_2022.docx" target="tabs" download>Functional Literacy Skills_2022</a>
                </div>
                <div class="col-md-4">
                  <a href="docs/ENTREPRENEURSHIP_SKILLS_2022.docx" target="tabs" download>ENTREPRENEURSHIP SKILLS 2022</a>
                </div>
                <div class="col-md-4">
                  <a href="docs/RFP_2021_Skills_for_Employment.docx" target="tabs" download>RFP 2021 Skills for Employment.docx</a>
                </div>
              </div>
              
            </div>
          </div>
                </section>

                
              </div>

              <div class="d-block text-center card-footer clearfix"></div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script>
// import Main from "@/Layout/Wrappers/baseLayout";
// import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";

import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  props: ["application_id", "data"],
  components: {
    // PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data: () => ({
    loading: false,
    getSchoolLoading: false,
    getSchoolTwoLoading: false,
    getSchoolThreeLoading: false,
    heading: "Screening Test Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    stOrigin: "",
    physicalChallenges: [
      { name: "Deaf", value: "deaf" },
      { name: "Dumb", value: "dumb" },
      { name: "Blind", value: "blind" },
      { name: "Lame", value: "lame" },
      { name: "Others", value: "others" },
    ],
    selectedChallenges: [],
    pry_school_state: "",
    sec_school_state: "",
    applicant: {},
    states: {},
    lgaLoading: false,
    lgaOrigin: {},
    ogunLgaOrigin: {},
    prevSchoolLga: {},
    primarySchools: {},
    secondarySchools: {},
    school_type: {},
    schoolLga1: "",
    schoolLga2: "",
    schoolLga3: "",
    ogunLgas: {},
    formTitle: "Passport",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    filetype: "",
    secSchoolLga: [],
    schoolOne: [],
    schoolTwo: [],
    years: [],
    schoolThree: [],
    from: 1950,
    to: new Date().getFullYear(),
  }),
  // layout: (h, page) => h(Main, [page]),
  methods: {
    getImgData(data) {
      this.form.image = data;
    },
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },

    fetchSchoolType() {
      axios
        .get(route("api.school_type"))
        .then((res) => {
          this.school_type = res.data;
        })
        .catch((err) => {});
    },
    fetchStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchOnlyOgunLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },

    fetchPublicPrimiarySchool(lgaid) {
      axios
        .get("/api/state/fetchPrimarySchool/" + lgaid)
        .then((res) => {
          this.primarySchools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchPublicSecondarySchool(lgaid, sch_type) {
      axios
        .get("/api/state/fetchSecondarySchool/" + lgaid + "/" + sch_type)
        .then((res) => {
          this.secondarySchools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },

    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolChoiceOne(schoolLga1) {
      this.getSchoolLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga1, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolOne = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    getSchoolChoiceTwo(schoolLga2) {
      this.getSchoolTwoLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga2, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolTwo = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading = false;
        });
    },
    getSchoolChoiceThree(schoolLga3) {
      this.getSchoolThreeLoading = true;
      axios
        .get(
          this.route("core.structure.school.get", {
            filters: { lga: schoolLga3, sch_choice: 1 },
          })
        )
        .then((res) => {
          this.schoolThree = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
    submitApplication() {
      this.$swal({
        icon: "warning",
        title: "Submit Application",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(route("alumni.create"), this.form)
            .then((res) => {
              toastr.success("Successfully Submitted the form", "Success");
              this.$inertia.visit("/alumni/form/" + res.data.id);
            })
            .catch((err) => {
              // console.log(err.response);
              this.$swal(
                "Error",
                `An account already exist for this user <a href="/alumni/form/${err.response.data.data}"> click  here </a> to view`,
                "error"
              );
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    inittahun() {
      let years = [];
      for (var i = this.from; i <= new Date().getFullYear() + 3; i++) {
        years.push(i);
      }

      this.years = years;
    },
  },
  computed: {},
  mounted() {
    this.fetchStates();
    // this.getApplicantDetails();
    this.fetchOgunLga();
    this.fetchOnlyOgunLgaOrigin();
    this.fetchSchoolType();

    this.inittahun();
  },
};
</script>

<style lang="scss" scoped>
hr {
  border: 2px solid #d3d3d35c !important;
}
.bg-plum-plate {
  height: 100vh !important;
}
</style>
