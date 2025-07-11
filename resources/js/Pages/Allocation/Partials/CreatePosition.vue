<template>
    <div>
      <form action="" method="post" @submit.prevent="savePosition()">
        <VueElementLoading :active="MCLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">  
          <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Position Name</span>
                </div>
                    <input type="text"  class="form-control" v-model="form.position_name" 
                     name="position_name" required/>
              </div>                          
          </div>
          <!-- <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Position Abbreviation</span>
                </div>
                    <input type="text"  class="form-control" v-model="form.abbreviation" 
                    :class="{ 'is-invalid': form.errors.has('abbreviation') }" name="abbreviation" required/>
                    <has-error :form="form" field="abbreviation"></has-error>
              </div>                          
          </div>  -->
          <div class="col-md-12 mt-4">
              <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                </div>
                <select class="form-control custom-select" id="" v-model="form.status"
                 name="status" required>
                    <option value>--Select Status--</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
              </div>                          
          </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    selected_class: Object,
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data: () => ({  
    MCLoading : false,
    classEdit : false,
    classOption : true,
    classAction : false,
    classActionLoading: false,
    class_arm : null,
    class : '',
    // form : new Form({
    //   position_name : '',
    //   abbreviation : '',
    //   status:''
    // }),
    form : {},
    positions : []
  }),
  
  methods: {

    
    savePosition(){
      this.MCLoading = true;
      let url = this.route("core.users.position.create_position")
      let form_data = new FormData;
        form_data.append('position_name', this.form.position_name);
        form_data.append('status', this.form.status);


      axios.post(url, form_data)
            .then(({ data }) => {
                this.MCLoading = false;
                this.$emit('position-created');
                this.$emit('success');
                this.closeMe();
                toastr["success"]("Created Successfully", "Create Success");
            })
            .catch((err) => {
                this.MCLoading = false;
                swal("Error", this.getMessage("failedMessage"), "error");
                // console.log(err)
            });
    },
    closeMe() {
      this.my_modal.hide("create-position");
    },    

  },

  mounted: function() {
    // this.getPositions()  ;
  }
};
</script>

<style scoped>
</style>
