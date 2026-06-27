class ProfilesController < ApplicationController
  before_action :require_login

  def show
    @search_histories = current_user.search_histories.order(created_at: :desc)
  end
end
