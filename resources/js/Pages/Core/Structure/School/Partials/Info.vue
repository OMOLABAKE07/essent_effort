<template>
  <div class="card-hover-shadow-2x mb-3 card">
    <div class="card-header-tab card-header">
      <div
        class="card-header-title font-size-lg text-capitalize font-weight-normal"
      >
        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
        School Information
      </div>

      <div class="btn-actions-pane-right actions-icon-btn">
        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
          <span slot="button-content"><font-awesome-icon icon="th" /></span>
          <div>
            <button
              type="button"
              tabindex="0"
              class="dropdown-item"
              @click="$bvModal.show('edit-school')"
              v-if="has_permission('core.structure.school.update')"
            >
              <i class="dropdown-icon lnr-inbox"></i>
              <span>Edit School Details</span>
            </button>
            <button
              type="button"
              tabindex="0"
              class="dropdown-item"
              @click="$bvModal.show('upload-school-logo')"
              v-if="has_permission('core.structure.school.upload_logo')"
            >
              <i class="dropdown-icon lnr-inbox"></i>
              <span>Change Logo</span>
            </button>
              <button
              type="button"
              tabindex="0"
              class="dropdown-item"
              @click.prevent="$bvModal.show('upload_stamp')"
              v-if="has_permission('core.structure.school.upload_logo')"
            >
              <i class="dropdown-icon lnr-inbox"></i>
              <span>Upload stamp</span>
            </button>
          </div>
        </b-dropdown>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <div class="widget-content p-0">
            <div class="widget-content-wrapper">
              <div class="widget-content-center mr-3">
                <img
                  width="42"
                  height="50"
                  :src="school.school_logo"
                  alt=""
                  class="rounded"
                />
              </div>
              <div class="widget-content-center">
                <div class="widget-heading">
                  {{ school.school_name }}
                    <inertia-link :href="'/location/'+school.schid" class="ml-3" v-if="school.longitude && school.latitude">
                        <span class="fa fa-map-marker fa-2x" title="View Location Google Map"></span>
                    </inertia-link>
                
                </div>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-striped">
            <tr>
              <th>LGA</th>
              <td>{{ school.lganame }}</td>
            </tr>
            <tr>
              <th>Email</th>
              <td>{{ school.school_email }}</td>
            </tr>
            <tr>
              <th>Phone</th>
              <td>{{ school.school_phone }}</td>
            </tr>
            <tr>
              <th>Code</th>
              <td>
                <div class="badge badge-danger">
                  {{ school.school_code }}
                </div>
              </td>
            </tr>
            <tr>
              <th>Category</th>
              <td>{{ school.school_category }}</td>
            </tr>
            <tr>
              <th>School Type</th>
              <td>{{ school.school_type.type }}</td>
            </tr>
            <tr>
              <th>Address</th>
              <td>{{ school.address }}</td>
            </tr>
            <tr>
                <th>School Stamp</th>
               <td>
                 <img :src="school.stamp" alt="School stamp">
               </td>
            </tr>
          </table>
          </div>
        </div>
      </div>
    </div>
    <div class="d-block text-right card-footer"></div>

    <b-modal id="edit-school" hide-footer title="Edit School" size="lg">
      <EditSchool :my_modal="this.$bvModal" :current_school="school" :disable_form="true" @school-updated="reload"/>
    </b-modal>

    <b-modal
        id="upload-school-logo" hide-footer title="Upload School logo" size="md"
      >
        <UploadSchooLogo
          :my_modal="this.$bvModal"
          :school="school"
          @school-logo-uploaded="reload()"
        />
    </b-modal>
    <b-modal id="upload_stamp" size="md" hide-footer title="Uplaod stamp">
      <UploadStamp :my_modal="this.$bvModal" :school="{id: school.schid}" @uploaded="reload()"  />
    </b-modal>
  </div>
</template>

<script>
import { library } from '@fortawesome/fontawesome-svg-core'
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
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import EditSchool from "./EditSchool";
import UploadSchooLogo from './UploadLogo';
import UploadStamp from './UploadStamp';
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
  faDotCircle,
)

export default {
  props: {
    school: {},
  },
  components: {
    'font-awesome-icon': FontAwesomeIcon,
    EditSchool,
    UploadSchooLogo,UploadStamp
  },
  methods:{
      reload(){
          this.$emit('school-updated');
          location.reload();
      }
  }
}
</script>

<style></style>
