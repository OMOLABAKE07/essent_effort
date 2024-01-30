<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Form
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <section>
                <h5>A. GENERAL INFROMATION</h5>
                <p>
                  Please note that this form is not a guarantee of admission
                  into any of the Ogun State Model Colleges but your eligibility
                  for writing the screening test. Therefore ensure that
                  you fill appropriately and submit after completion.
                </p>
                <p>
                  Ensure that you enter your preferred school of choice and
                  other available options to allow shedding of candidates in
                  case the 1st choice is filled-up as request for change of
                  choice of school shall not be entertained without valid
                  reason(s). Your 1st choice of school will automatically serve
                  as your Examination Centre.
                </p>
                <p>
                  Candidates are to give full, correct and detailed information
                  where necessary. Otherwise, the application will be invalid.
                </p>
                <br />
                <p>Thank you</p>
              </section>
              
              <div v-if="data.apptype_name == 'Intra Transfer'">
                <Intra :application_id="application_id" />
              </div>
              <div v-else>
                <Inter :application_id="application_id" />
              </div>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";
import UploadPassport from "./partials/UploadPassport";
import Intra from "./partials/Intra";
import Inter from "./partials/Inter";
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
    PageTitle,
    createAcct,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    UploadPassport,Intra,Inter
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
    prev_school_state: "",
    applicant: {},
    states: {},
    lgaLoading: false,
    lgaOrigin: {},
    prevSchoolLga: {},
    schoolLga1: "",
    schoolLga2: "",
    schoolLga3: "",
    ogunLgas: {},
    formTitle: "Passport",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    filetype: "",
    schoolOne: [],
    schoolTwo: [],
    schoolThree: [],
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    getImgData(data) {
      this.form.image = data;
    },
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },
   
  },
  mounted() {
    this.heading = this.data.apptype_name;
  },
};
</script>

<style>
</style>
