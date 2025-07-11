<template>
  <div class="app-inner-layout">
    <div class="card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            You school is located at <br> <b class="text-info">Latitude:</b> <b class="text-danger">{{ geolocation?.lat }} </b> <br>
            <b class="text-info">Longitude:</b>
            <b class="text-danger">{{ geolocation?.lng }}</b> <br>
            You can also confirm this on the map. if you are sure of this click
            the save location button bellow
          </div>
          <div class="col-md-8">
            <GmapMap
              :center="{
                lat: parseFloat(geolocation?.lat),
                lng: parseFloat(geolocation?.lng),
              }"
              :zoom="10"
              map-type-id="terrain"
              style="width: 100%; height: 300px"
              streetViewControl="true"
            >
              <GmapMarker
                :position="{
                  lable: school.school_name,
                  lat: parseFloat(geolocation?.lat),
                  lng: parseFloat(geolocation?.lng),
                }"
                :clickable="false"
                :draggable="false"
              />
            </GmapMap>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          v-if="this.geolocation"
          type="submit"
          class="btn btn-primary btn-sm"
          @click="saveMyLocation"
        >
          Save Location
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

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
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },

  data: () => ({
    current_tag: false,
    geolocation: {},
    loading: false,
  }),
  props: {
    school: Object,
    my_modal: Object,
  },
  methods: {
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("set_geo_location");
    },
    setCurrent(cur) {
      this.current = cur;
    },
    getMyLocation() {
      this.loading = true;
      this.$getLocation({})
        .then((coordinates) => {
          this.geolocation = coordinates;
          console.log("my current geo === ", this.geolocation);
        })
        .catch((err) => {
          // alert('No access granted')
        })
        .finally(() => {
          this.loading = false;
        });
    },
    saveMyLocation() {
      this.loading = true;
      axios
        .put(route("location.update", { id: this.school.id }), this.geolocation)
        .then((response) => {
          toastr.success("Location updated successfully");
          this.$emit("geo-location-updated");
        })
        .catch((error) => {
          toastr.error(error.response.data.message);
        })
        .finally(() => {
          this.closeMe();
          this.loading = false;
        });
    },
  },
  mounted() {
    this.geolocation.lat = this.school?.latitude
    this.geolocation.lng = this.school?.longitude
    this.getMyLocation();
  },
  created() {},
};
</script>
