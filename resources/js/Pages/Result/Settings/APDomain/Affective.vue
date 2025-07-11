<template>
  <div class="main-card mb-4 card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-header">
      <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>Affective Domain
      <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
        <button class="btn btn-alternate mr-3"
            @click="$bvModal.show('create-affectives')" ><i class="pe-7s-plus"></i> Add New
        </button>
        </div>
    </div>
    <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
              <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Keys</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                   <tr v-for="(af,index) in affectives" :key="af.id">
                     <td>{{index+1}}</td>
                     <td>{{af.name}}</td>
                     <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="$bvModal.show('edit-affective'); setCurrent(af);"
                              >
                                <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                                <span>Edit</span>
                              </button>
                            </div>
                            <!-- <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                  >
                                    <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                    <span>Delete</span>
                                  </button>
                            </div>  -->
                          </b-dropdown>
                        </div>
                     </td>
                   </tr>
                </tbody>
              </table>
          </div>
        </div>

    </div>

    <b-modal :id="'create-affectives'" hide-footer>
        <template v-slot:modal-title>
          Add New Affectives Domain
          <b-badge href="#" variant="info" id="addAffective" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'addAffective'"
          :placement="'right'"
          title="Add New"
          triggers="hover focus"
          :content="'Here allow you to add new affective domain name by filling the form in the dialog box appropriately then click on save button.'"
        ></b-popover>
        <AddAffective
          :my_modal="this.$bvModal"
        />
    </b-modal>

     <!-- Edit Session/Term Modal  -->
    <b-modal :id="'edit-affective'" hide-footer>
        <template v-slot:modal-title>
          Edit
          <b-badge href="#" variant="info" id="editGradeInfo" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'editGradeInfo'"
          :placement="'right'"
          title="Edit"
          triggers="hover focus"
          :content="'Here allow you to edit your grade to your own preference by filling the dialog box appropriately then click on save button.'"
        ></b-popover>
        <EditAffective
          :my_modal="this.$bvModal" :affective="current"
        />
    </b-modal>
  </div>
</template>

<script>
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
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import EditAffective from "./EditAffective";
import AddAffective from './AddAffective'


export default {
  props: {
    affectives: {},
   },
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    EditAffective,
    AddAffective
  },
  data() {
    return {
      loading:false,
      current:{}
    };
  },
  methods: {
    setCurrent(data){
      this.current = data;
    },
  },
  mounted: function () {

  },

};
</script>

<style scoped>

</style>
