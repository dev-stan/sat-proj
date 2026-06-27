Rails.application.routes.draw do
  root to: "pages#home"
  get "search", to: "pages#search"

  get "register", to: "registrations#new"
  post "register", to: "registrations#create"

  get "login", to: "sessions#new"
  post "login", to: "sessions#create"
  delete "logout", to: "sessions#destroy"

  get "profile", to: "profiles#show"
end
