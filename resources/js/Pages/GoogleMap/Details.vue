<template>
  <div class="app-inner-layout">
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-5 mb-3">
        <div class="card card-body">
          <div class="row">
            <div class="col-md-12 mb-3">
              <div class="widget-content p-0">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left mr-3">
                    <img
                      width="42"
                      height="50"
                      :src="school.school_logo"
                      alt=""
                      class="rounded"
                    />
                  </div>
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      {{ school.school_name }} {{ school.lga.lganame }}
                    </div>
                    <div class="widget-subheading">
                      {{ school.school_type.type }} ({{
                        school.school_category
                      }})
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="badge badge-danger" v-if="school.school_code">
                      {{ school.school_code }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3 text-center">
              <p>LNG</p>
              <span>{{ school.longitude }}</span>
            </div>
            <div
              class="col-md-6 mb-3 text-center"
              style="border-left: 1px solid black"
            >
              <p>LAT</p>
              <span>{{ school.latitude }}</span>
            </div>
            <div class="col-md-12 mt-3 text-center">
              <button
                class="btn btn-sm btn-info"
                type="button"
                @click="configureLocation(school)"
              >
                Get School Geo-Location
              </button>
              <p class="text-danger mt-4">
                Kindly Ensure you are within the school Premise
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-7 mb-3">
        <GmapMap
          :center="{
            lat: parseFloat(school.latitude),
            lng: parseFloat(school.longitude),
          }"
          :zoom="10"
          map-type-id="terrain"
          style="width: 100%; height: 300px"
          streetViewControl="true"
        >
          <GmapMarker
            :position="{
              lable: 'school NAme',
              lat: parseFloat(school.latitude),
              lng: parseFloat(school.longitude),
            }"
            :clickable="true"
            :draggable="false"
          />
        </GmapMap>
      </div>
    </div>
    <hr />
    <div class="row text-center">
      <div
        class="col-md-12"
        v-if="
          school.school_pictures == null || school.school_pictures.length < 4
        "
      >
        <div class="alert alert-info">
          <p>
            You are require to upload the Front, Right, Left and Back picture on
            the schoool
          </p>
          <b>
            Choose Your Files
            <small class="text-danger">(select multiple)</small>
          </b>
          <input type="file" multiple accept="image/*" @change="onChange" />
          <br /><br />
          <button
            type="button"
            class="btn btn-sm btn-primary"
            @click="onUpload"
          >
            Upload Pictures
          </button>
        </div>
      </div>
      <div
        class="col-md-3"
        v-for="(picture, index) in school.school_pictures"
        :key="index"
      >
        <img :src="picture" alt="" width="100px" height="100px" />
      </div>
    </div>

    <b-modal
      id="set_geo_location"
      hide-footer
      size="lg"
      :title="'Set My School Geo Location '"
    >
      <SetLocation
        :school="current"
        :my_modal="this.$bvModal"
        @geo-location-updated="reloadPage"
      />
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import SetLocation from "./Partials/SetLocation";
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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    SetLocation,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Schools Geolocation",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",
    current: {},

    geolocation: {},
    loading: false,

    center: {
      lat: 7.14777,
      lng: 3.339374,
    },
    
    current_tag: false,
    imagesArray: [],
  }),
  props: {
    school: Object,
  },
  methods: {
    async setCurrent(cur) {
      this.current = cur;
    },
    async configureLocation(school) {
      await this.setCurrent(school);
      this.$bvModal.show('set_geo_location');
    },
    onChange(event) {
      this.imagesArray = event.target.files;
    },
    onUpload() {
      const formData = new FormData();
      for (const i of Object.keys(this.imagesArray)) {
        formData.append("imagesArray[]", this.imagesArray[i]);
      }
      formData.append("school_id", this.school.id);
      formData.append("school_code", this.school.school_code);
      axios
        .post(route("location.upload_school_pictures"), formData, {})
        .then((res) => {
          toastr.success("Pictures Uploaded Successfully");
          //   this.reloadPage();
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {
          this.$inertia.reload();
        });
    },
    reloadPage() {
      this.$inertia.reload();
    },
  },
  mounted() {},
  created() {},
};
</script>
