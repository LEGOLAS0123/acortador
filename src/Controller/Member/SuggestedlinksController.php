<?php

namespace App\Controller\Member;

use Cake\Mailer\MailerAwareTrait;
use Cake\Datasource\ConnectionManager;

/**
 * @property \App\Model\Table\SuggestedlinksTable $Suggestedlinks
 */
class SuggestedlinksController extends AppMemberController
{
    use MailerAwareTrait;

    public function index()
    {
		if ($this->getRequest()->is('post')) {
			$user_id = 1;
			if (null !== $this->Auth->user('id')) {
				$user_id = $this->Auth->user('id');
			}
			$user = $this->Suggestedlinks->Users->find()->where(['status' => 1, 'id' => $user_id])->first();
			if (!$user) {
				$this->Flash->error(__('Invalid user'));
			}
			
			$url = trim($this->getRequest()->getData('url'));
			$url = str_replace(" ", "%20", $url);
			$url = parse_url($url, PHP_URL_SCHEME) === null ? 'http://' . $url : $url;
			$this->setRequest($this->getRequest()->withData('url', $url));
			
			$domain = '';
			if ($this->getRequest()->getData('domain')) {
				$domain = $this->getRequest()->getData('domain');
			}
			if (!in_array($domain, get_multi_domains_list())) {
				$domain = '';
			}
			
			$linkWhere = [
				'url_hash' => sha1($this->getRequest()->getData('url')),
				'user_id' => $user->id,
				'status' => 1,
				'ad_type' => $this->getRequest()->getData('ad_type'),
				'url' => $this->getRequest()->getData('url'),
			];

			if ($this->getRequest()->getData('alias') && strlen($this->getRequest()->getData('alias')) > 0) {
				$linkWhere['alias'] = $this->getRequest()->getData('alias');
			}
			
			$link = $this->Suggestedlinks->Links->find()->where($linkWhere)->first();

			if ($link) {
				$this->Flash->success(__('<div class="form-group"><div class="input-group"><input class="form-control input-lg" value="'.get_short_url($link->alias, $link->domain).'" readonly="" onfocus="javascript:this.select()"><div class="input-group-addon copy-it" data-clipboard-text="'.get_short_url($link->alias, $link->domain).'" data-toggle="tooltip" data-placement="left" title="" data-original-title="Copy"><i class="fa fa-clone"></i></div></div></div>'), ['escape' => false]);
			}else{
				$user_plan = get_user_plan($user->id);
				if ($user_plan->url_daily_limit) {
					$start = Time::now()->startOfDay()->format('Y-m-d H:i:s');
					$end = Time::now()->endOfDay()->format('Y-m-d H:i:s');

					$links_daily_count = $this->Suggestedlinks->Links->find()
						->where([
							'user_id' => $user_id,
							"created BETWEEN :date1 AND :date2",
						])
						->bind(':date1', $start, 'datetime')
						->bind(':date2', $end, 'datetime')
						->count();

					if ($links_daily_count >= $user_plan->url_daily_limit) {
						$this->Flash->error(__('Your account has exceeded its daily created short links limit.'));
					}
				}

				if ($user_plan->url_monthly_limit) {
					$start = Time::now()->startOfMonth()->format('Y-m-d H:i:s');
					$end = Time::now()->endOfMonth()->format('Y-m-d H:i:s');

					$links_monthly_count = $this->Suggestedlinks->Links->find()
						->where([
							'user_id' => $user_id,
							"created BETWEEN :date1 AND :date2",
						])
						->bind(':date1', $start, 'datetime')
						->bind(':date2', $end, 'datetime')
						->count();
					
					if ($links_monthly_count >= $user_plan->url_monthly_limit) {
						$this->Flash->error(__('Your account has exceeded its monthly created short links limit.'));
					}
				}
				
				$link = $this->Suggestedlinks->Links->newEntity();
				$data = [];

				$data['user_id'] = $user->id;
				$data['url'] = $this->getRequest()->getData('url');
				$data['url_hash'] = sha1($this->getRequest()->getData('url'));

				$data['domain'] = $domain;

				if ($user_plan->alias && !empty($this->getRequest()->getData('alias'))) {
					$data['alias'] = $this->getRequest()->getData('alias');
				} else {
					$data['alias'] = $this->Suggestedlinks->Links->geturl();
				}

				$data['ad_type'] = $this->getRequest()->getData('ad_type');
				$link->category_id = $this->getRequest()->getData('category_id');
				$link->description = $this->getRequest()->getData('description');
				$link->status = 1;
				$link->hits = 0;
				$link->method = 1;
				$linkMeta = [
					'title' => '',
					'image' => '',
				];

				if ($user_id === 1 && get_option('disable_meta_home') === 'no') {
					$linkMeta = $this->Suggestedlinks->Links->getLinkMeta($this->getRequest()->getData('url'));
				}

				if ($user_id !== 1 && get_option('disable_meta_member') === 'no') {
					$linkMeta = $this->Suggestedlinks->Links->getLinkMeta($this->getRequest()->getData('url'));
				}

				$data['title'] = $linkMeta['title'];
				$link->image = $linkMeta['image'];

				$link = $this->Suggestedlinks->Links->patchEntity($link, $data);
				if ($this->Suggestedlinks->Links->save($link)) {
					$this->Flash->success(__('<div class="form-group"><div class="input-group"><input class="form-control input-lg" value="'.get_short_url($link->alias, $domain).'" readonly="" onfocus="javascript:this.select()"><div class="input-group-addon copy-it" data-clipboard-text="'.get_short_url($link->alias, $domain).'" data-toggle="tooltip" data-placement="left" title="" data-original-title="Copy"><i class="fa fa-clone"></i></div></div></div>'), ['escape' => false]);
				}else{
					$message = __('Invalid URL.');
					if ($link->getErrors()) {
						$error_msg = [];
						foreach ($link->getErrors() as $errors) {
							if (is_array($errors)) {
								foreach ($errors as $error) {
									$error_msg[] = $error;
								}
							} else {
								$error_msg[] = $errors;
							}
						}
						if (!empty($error_msg)) {
							$message = implode("<br>", $error_msg);
						}
					}
					$this->Flash->error($message);
				}
			}
        }
		
		$conn = ConnectionManager::get('default');
		$stmt = $conn->execute('select suggestedlinks.* from suggestedlinks where NOT EXISTS (select url from links where links.url = suggestedlinks.link and links.user_id = '.$this->Auth->user('id').' limit 1) and suggestedlinks.active = 1 group by suggestedlinks.id order by suggestedlinks.id desc limit 10;');
		$links = $stmt->fetchAll('assoc');
        
        $this->set('links', $links);
    }
}
