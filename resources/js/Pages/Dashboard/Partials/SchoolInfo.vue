<template>
<div class="main-card card">
    <div class="alert alert-info text-center">
      Fill this form when you are in school
    </div>
      <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
        />
     <form @submit.prevent="completeSchoolInfo" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
            <h4>{{error_mssg}}</h4>
          </div>
        <div class="row">
          <div class="col-md-12">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Ward</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.wards" placeholder="5" required />
                    </div>
                </div>
          </div>
          <div class="col-md-12">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">School Location</span>
                        </div>
                        <select name="" v-model="form.school_location" class="form-control" required>
                            <option value="">Choose Location</option>
                            <option value="rural">Rural</option>
                            <option value="urban">Urban</option>
                        </select>
                    </div>
                </div>
          </div>
          <div class="col-md-12">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Latitude</span>
                        </div>
                        <input type="text" class="form-control" id="lat" v-model="form.latitude" placeholder="81.90454" required />
                    </div>
                </div>
          </div>
          <div class="col-md-12">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Longitude</span>
                        </div>
                        <input type="text" class="form-control" id="lng" v-model="form.longitude" placeholder="74.90454" required />
                    </div>
                </div>
          </div>
          <div class="col-md-12 mt-3">
              <div class="alert alert-info">
                  <div class="row">
                      <div class="col-md-8">
                        This button automatically helps to generate Longitude and Latitude of your SCHOOL LOCATION.
                        Please ensure you are in the SCHOOL PREMISE before using this button otherwise CANCEL and do it later.
                      </div>
                      <div class="col-md-4">
                            <button class="btn btn-secondary" type="button" @click="getPosition">Get Position</button>
                      </div>
                  </div>
              </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" >Save</button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    'v-select': vSelect,
  },
  props:['my_modal', 'data'],
  data() {
      return {
            form: {},
          selected:{},
          sch_n: '',
          loading:false,
          filters: {},
          schools: [],
          error_mssg:"",
          school_programmes:[],
          class_school:[],
          getClassesLoading: false,
      }
  },
  methods: {
    completeSchoolInfo() {
        this.loading = true;
        this.form.longitude = document.getElementById('lng').value
        this.form.latitude = document.getElementById('lat').value
    let url = this.route("core.structure.school.update_school_info", {school_id : this.$page.props.auth.school.id});
        axios.post(url, this.form)
        .then(res => {
            this.loading = false;
            toastr.success("School Information Completed");
            this.closeMe();

        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to complete school information");
        }).finally(() => {this.loading = false})
    },
    getDataImg(data){
        this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("add-school-info");
    },

    getPosition: function() {
      navigator.geolocation.getCurrentPosition(position => {
         document.getElementById('lat').value = position.coords.latitude
        document.getElementById('lng').value = position.coords.longitude
        this.form.latitude = position.coords.latitude
        this.form.longitude = position.coords.longitude
      });
    }
  },
  mounted() {
      
  },
}
</script>