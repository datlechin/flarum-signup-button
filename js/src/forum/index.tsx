import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import type { IButtonAttrs } from 'flarum/common/components/Button';
import IndexSidebar from 'flarum/forum/components/IndexSidebar';
import type Mithril from 'mithril';

app.initializers.add('datlechin-signup-button', () => {
  extend(IndexSidebar.prototype, 'items', function (items) {
    if (app.session.user) return;

    // Guests are asked to log in when they press it.
    if (items.has('newDiscussion')) {
      (items.get('newDiscussion') as Mithril.Vnode<IButtonAttrs>).attrs.icon = 'fas fa-sign-in-alt';
    }

    if (app.forum.attribute('allowSignUp')) {
      items.add(
        'signupButton',
        <Button className="Button Button--primary SignUpButton" onclick={() => app.modal.show(() => import('flarum/forum/components/SignUpModal'))}>
          {app.translator.trans('datlechin-signup-button.forum.index.sign_up_button')}
        </Button>,
        100
      );
    }
  });
});
