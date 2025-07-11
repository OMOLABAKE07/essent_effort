<template>
    <div class="main-card mb-3 card shadow-none">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <b-row>
        <b-col md="6"></b-col>
        <b-col md="3"></b-col>
        <b-col md="3">
                  <b>Enable C.A Reportsheet</b>
                  <toggle-button
                      v-model="value"
                      :color="'var(--primary)'"
                      :labels="{checked: 'YES', unchecked: 'NO'}"
                      @change="updateSettings($event)"/>
        </b-col>
      </b-row>
      <!-- ✔️ -->
      <div class="card-body">
         <h4 class="card-title">Template Samples </h4>
          <div role="alert" class="mbg-3 alert alert-info alert-dismissible fade show">
            <span class="fa fa-info-circle"></span> The current template is the one with the green outline, to change to another template simply click on the image of the template sample.
          </div>


           <div class="col-sm-4 mb-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Division</span>
                      </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.div_id"
                    @change="getActiveTemplate"
                  >
                  <!-- @change="getRecord()" -->
                    <option value="">-- Select Division --</option>
                    <option
                      v-for="division in divisions"
                      :key="division.id"
                      :value="division.id"
                    >
                      {{ division.name }}
                    </option>
                  </select>
                  </div>
              </div>





          <div v-if="form.div_id != ''">
            <div class="row mt-3">
              <!-- <div class="col-sm-6 col-xl-4">
                  <h6>Sample 1</h6>
                  <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample1')" v-if="template.result_sample == 'Sample 1'">
                    <span class="checked">✔️</span>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1605719570/ResultTemplates/mebe5yxijhcldkpjodco.png" style="width:100%;"/>
                    <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️  </span>
                  </button>
                  <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample1')" v-else>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1605719570/ResultTemplates/mebe5yxijhcldkpjodco.png" style="width:100%;"/>
                  </button>
                  <center v-if="template.result_sample != 'Sample 1'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 1')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Sample 2</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample2')"  v-if="template.result_sample == 'Sample 2'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1605719584/ResultTemplates/oja59f7ecjp4dps7zyvb.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️</span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary"  @click="preview('sample2')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1605719584/ResultTemplates/oja59f7ecjp4dps7zyvb.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 2'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 2')" >Select</button>
                  </center>
              </div> -->
              <div class="col-sm-6 col-xl-4">
                <h6>Primary</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample2')"  v-if="template.result_sample == 'Sample 2'">
                    <span class="checked">✔️</span>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635769611/ResultTemplates/r4hzjo5og1cc0yrsgnms.jpg" style="width:100%;"/>
                    <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside">✔️ </span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample2')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635769611/ResultTemplates/r4hzjo5og1cc0yrsgnms.jpg" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 2'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 2')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Junior Secondary</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample3')"  v-if="template.result_sample == 'Sample 3'">
                    <span class="checked">✔️</span>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635769611/ResultTemplates/r4hzjo5og1cc0yrsgnms.jpg" style="width:100%;"/>
                    <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside">✔️ </span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample3')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635769611/ResultTemplates/r4hzjo5og1cc0yrsgnms.jpg" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 3'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 3')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Senior Secondary</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample4')"  v-if="template.result_sample == 'Sample 4'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1605719605/ResultTemplates/qffdo8apu4fgrawwfr3y.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside">✔️ </span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample4')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635604697/ResultTemplates/q4yfcs6sthm16eo1zsd8.jpg" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 4'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 4')" >Select</button>
                  </center>
              </div>
              <!-- <div class="col-sm-6 col-xl-4">
                <h6>Sample 5</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample5')"  v-if="template.result_sample == 'Sample 5'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1607614266/ResultTemplates/fsyya7tejpvvsynxydor.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside">✔️ </span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample5')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1607614266/ResultTemplates/fsyya7tejpvvsynxydor.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 5'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 5')" >Select</button>
                  </center>
              </div> -->
              <!-- <div class="col-sm-6 col-xl-4">
                <h6>Sample 6</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample6')"  v-if="template.result_sample == 'Sample 6'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741193/ResultTemplates/xvx1wdzsksotdx2eu6hd.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside">✔️ </span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample6')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741193/ResultTemplates/xvx1wdzsksotdx2eu6hd.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 6'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 6')" >Select</button>
                  </center>
              </div>

              <div class="col-sm-6 col-xl-4">
                  <h6>Sample 7</h6>
                  <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample7')" v-if="template.result_sample == 'Sample 7'">
                    <span class="checked">✔️</span>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741843/ResultTemplates/nvhwz3ecpo9kequrdozy.png" style="width:100%;"/>
                    <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️  </span>
                  </button>
                  <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary" @click="preview('sample7')" v-else>
                    <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741843/ResultTemplates/nvhwz3ecpo9kequrdozy.png" style="width:100%;"/>
                  </button>
                  <center v-if="template.result_sample != 'Sample 7'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 7')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Sample 8</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample8')"  v-if="template.result_sample == 'Sample 8'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741912/ResultTemplates/gyq4qgkhq5bp6zqi3qtn.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️</span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary"  @click="preview('sample8')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1611741912/ResultTemplates/gyq4qgkhq5bp6zqi3qtn.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 8'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 8')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Sample 9</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample9')"  v-if="template.result_sample == 'Sample 9'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1613549330/ResultTemplates/ecusz5hlqget7asyqqqj.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️</span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary"  @click="preview('sample9')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1613549330/ResultTemplates/ecusz5hlqget7asyqqqj.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 9'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 9')" >Select</button>
                  </center>
              </div>
              <div class="col-sm-6 col-xl-4">
                <h6>Sample 10</h6>
                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-primary" @click="preview('sample10')"  v-if="template.result_sample == 'Sample 10'">
                  <span class="checked">✔️</span>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1618655037/ResultTemplates/vgmmcv8vpgxmzzhjx8lv.png" style="width:100%;"/>
                  <span class="badge badge-primary badge-dot badge-dot-lg badge-dot-inside"> ✔️</span>
                </button>

                <button class="btn-icon-vertical mb-3 btn-transition btn-block btn btn-outline-secondary"  @click="preview('sample10')"  v-else>
                  <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1618655037/ResultTemplates/vgmmcv8vpgxmzzhjx8lv.png" style="width:100%;"/>
                </button>
                <center v-if="template.result_sample != 'Sample 10'">
                    <button class="btn btn-primary"  @click="setTemplate('Sample 10')" >Select</button>
                  </center>
              </div> -->
            </div>
          </div>
      </div>
      <!-- template preview modal  -->
        <b-modal id="preview" hide-footer size="xl" title="Template Preview">
          <preview :image="image" :my_modal="this.$bvModal"/>
        </b-modal>
    </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import {ToggleButton} from 'vue-js-toggle-button';
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import preview from "./TemplatePreview";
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
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    ToggleButton,
    preview
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Set Result Templates",
    };
  },
  data() {
    return {
      loading:false,
      template:{},
      image:"",
      divisions:{},
      subschid: this.$cookies.get("current_sub_school"),
      filter: {
        div_id: "",
        sesterm_id: '',
      },
      value: false,
      form:new Form({
        sample:'',
        div_id: "",
      }),
    };
  },
  methods: {
    getActiveTemplate(){
      this.loading = true;
        axios
        .post(route("result.admin.setup.template.fetch"),{div_id: this.form.div_id})
        .then((res) => {
          this.template = res.data;
          if(res.data.enable_ca_report == 'yes'){
             this.value = true;
          }
          else if (res.data.enable_ca_report == 'no'){
             this.value= false;
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    setTemplate(sample){

      this.loading = true;
      this.form.sample = sample;

      this.form.post(route("result.admin.setup.template.set"))
      .then(({data}) => {
        toastr["success"]("Result Template successfully set", "Success");
        this.loading = false;
        eventBus.$emit("setTemplate");
      })
      .catch((err) => {
        // swal("Error", this.getMessage("failedMessage"), "error");
        this.loading = false;
      })
      .finally(() => {

      });
    },
    preview(sample){
      if (sample == 'sample1') {
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1605719570/ResultTemplates/mebe5yxijhcldkpjodco.png';
      }else if(sample == 'sample2'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1605719584/ResultTemplates/oja59f7ecjp4dps7zyvb.png';
      }else if(sample == 'sample3'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1635769611/ResultTemplates/r4hzjo5og1cc0yrsgnms.jpg';
      }else if (sample == 'sample4'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1635604697/ResultTemplates/q4yfcs6sthm16eo1zsd8.jpg';
      }
      else if (sample == 'sample5'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1607614266/ResultTemplates/fsyya7tejpvvsynxydor.png';
      }
      else if (sample == 'sample6'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1611741193/ResultTemplates/xvx1wdzsksotdx2eu6hd.png';
      }
      else if (sample == 'sample7'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1611741843/ResultTemplates/nvhwz3ecpo9kequrdozy.png';
      }
      else if (sample == 'sample8'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1611741912/ResultTemplates/gyq4qgkhq5bp6zqi3qtn.png';
      }
      else if (sample == 'sample9'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1613549330/ResultTemplates/ecusz5hlqget7asyqqqj.png';
      }
      else if (sample == 'sample10'){
          this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1618655037/ResultTemplates/vgmmcv8vpgxmzzhjx8lv.png';
      }
      else {
         this.image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1607614266/ResultTemplates/fsyya7tejpvvsynxydor.png';
      }
      this.$bvModal.show('preview');
    },

    updateSettings(event){
      axios.post(route("result.admin.setup.ca_report.toggle"), {value: event.value})
      .then(({ data }) => {
          this.loading = false;
          toastr["success"]("CA Report status successfully changed","Success");
          eventBus.$emit("setTemplate");
          })
          .catch((err) => {
             this.loading = false;
          //  swal("Error", this.getMessage("failedMessage"), "error");
          });
    },
    getAllDivisions() {
        this.Loading = true;
        axios
          .get(route("api.divisions"))
          .then((res) => {
            this.divisions = res.data.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
          this.Loading = false;
          });
      },
  },
 created() {
    // this.getActiveTemplate();
    eventBus.$on('setTemplate', ()=>{
        this.getActiveTemplate();
    });
  },
  mounted: function(){
    this.getAllDivisions();
  }
};
</script>
<style scoped>
.checked{
      font-size: 50px;
      position: absolute;
      right: 38%;
      top: 38%;
}
</style>
