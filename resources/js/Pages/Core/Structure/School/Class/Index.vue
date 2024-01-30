<template>
  <div class="card-hover-shadow-2x mb-3 card">
    <div class="card-header-tab card-header">
      <div
        class="card-header-title font-size-lg text-capitalize font-weight-normal"
      >
        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
        Manage Class Arms
      </div>
    </div>
    <div class="card-body">
      <span class="sm" style="color: red"> (NOTE: Each class is to start from Arm 'A')</span>
      <div class="row">
        <div class="col-md-12">
          <div class="table-ve">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <table
              class="align-middle my-3 table table-borderless table-striped table-hover m-2"
            >
              <thead>
                <tr>
                  <th width="3%">#</th>
                  <th width="35%">Class</th>
                  <th width="">Class Arms</th>
                  <th width="20%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(cl, index) in classes" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>{{ cl.class_name }} {{ cl.prog_name }}</td>
                  <td>
                    <div v-if="cl.class_desc.length">
                      <span
                        class="badge badge-secondary m-1 font-weight-bold"
                        v-for="(description, index2) in cl.class_desc"
                        :key="index2"
                      >
                        {{ description.name }}
                        <font-awesome-icon v-if="has_permission('core.structure.school.class.manage')" icon="trash-alt" class="clickable red" @click="removeClass(description.id)"/>
                      </span>
                    </div>
                    <div v-else>
                      <div class="alert alert-info font-weight-bold">No arms attached!, to add one click 👉</div>
                    </div>
                  </td>
                  <td>
                    <button
                      class="btn btn-primary btn-sm"
                      @click="
                        setCurrent(cl)
                        $bvModal.show('add-class')
                      "
                      v-if="has_permission('core.structure.school.class.manage')"
                    >
                      Add Arms
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="d-block text-right card-footer"></div>
    <b-modal id="add-class" hide-footer title="Add Class" size="lg">
      <ManageClass
        :my_modal="this.$bvModal"
        :class_info="current"
        :school_id="school.schid"
        @class-created="getAvailableClass()"
      />
    </b-modal>
  </div>
</template>

<script>
import ManageClass from './Partials/ManagClass'
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt
} from "@fortawesome/free-solid-svg-icons";
library.add(
  faTrashAlt
);
export default {
  props: {
    school: Object,
  },
  components: {
    ManageClass,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data: () => {
    return {
      loading: false,
      classes: {},
      current:{}
    }
  },
  methods: {
    getAvailableClass() {
      this.loading = true
      var url = this.route('core.structure.classes.get_all_classes_with_description', {
        school_id: this.school.schid,
      })
      axios
        .get(url)
        .then((res) => {
          this.loading = false
          this.classes = res.data
        })
        .catch((err) => {
          this.loading = false
        })
    },
    removeClass(id){
      this.$swal({
        icon: "warning",
        title: "Delete Class",
        text: "Are you sure you want to Perform this operation ?",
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
              var url = this.route('core.structure.classes.remove_class');
                axios.post(url,{class_school_id : id , school_id : this.school.schid})
                .then(res=>{
                    this.loading = false
                    this.getAvailableClass()
                }).catch(err=>{
                      this.loading = false
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
    },
    
    setCurrent(c) {
      this.current = c;
    },
  },
  mounted() {
   
    this.getAvailableClass()
  },
}
</script>

<style scoped>
.clickable{
    cursor: pointer;
    margin-left: 10px;
}
</style>
