#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <sys/shm.h>        /* shmat(), IPC_RMID        */
#include <errno.h>          /* errno, ECHILD            */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <unistd.h>
#include <stdbool.h>

typedef sem_t Semaphore ; 

Semaphore *SmokerSem[3] ;
Semaphore *SellerSem ;


int main()
{
	int i, shmid, shmid1, shmid2, shmid3, *spirta, *kapnos, *xarti ;
	pid_t pid[4] ;
	key_t shmkey, shmkey1, shmkey2, shmkey3 ;	
	int *random  ;

	shmkey = ftok("/dev/null" ,5) ;
	shmid = shmget (shmkey, sizeof(int), 0777 | IPC_CREAT) ;
	shmkey1 = ftok("/dev/null" ,10) ;
	shmid1 = shmget (shmkey1, sizeof(int), 0777 | IPC_CREAT) ;
	shmkey2 = ftok("/dev/null" ,15) ;
	shmid2 = shmget (shmkey2, sizeof(int), 0777 | IPC_CREAT) ;
	shmkey3 = ftok("/dev/null" ,20) ;
	shmid3 = shmget (shmkey3, sizeof(int), 0777 | IPC_CREAT) ;
	
	if(shmid < 0 || shmid1 < 0 || shmid2 < 0 || shmid3 < 0)
	{
		perror ("shmget\n");
        exit (1);
	}
	
	kapnos = (int *) shmat(shmid, 0, 0) ;
	*kapnos = 0 ;
	xarti = (int *) shmat(shmid1, 0, 0) ;
	*xarti = 0 ;
	spirta = (int *) shmat(shmid2, 0, 0) ;
	*spirta = 0 ;
	random = (int *) shmat(shmid3, 0, 0) ;
	*random = 0 ;
	
	SmokerSem[0] = sem_open ("Sem0", O_CREAT|O_EXCL, 0644, 0) ; 
	SmokerSem[1] = sem_open ("Sem1", O_CREAT|O_EXCL, 0644, 0) ;
	SmokerSem[2] = sem_open ("Sem2", O_CREAT|O_EXCL, 0644, 0) ;
	SellerSem = sem_open ("Sem3", O_CREAT|O_EXCL, 0644 ,1) ;
	
	system("clear") ;
	
	for(i = 0 ; i < 4 ; i++)
	{
		pid[i] = fork() ;
		if(pid[i] == 0)
		{
			break ;
		}
		else if(pid[i] < 0 )
		{
			printf("\nfork failed") ;
		}
	}
	
	
	//Seller
	if(pid[0] == 0)
	{
		
		while(true)
		{
			*random = rand() & 3 ;
			sem_wait(SellerSem) ;
			sleep(2) ;
			if(*random == 0)
			{
				*xarti = 1 ;
				*spirta = 1 ;
			}
			else if(*random == 1)
			{
				*kapnos = 1 ;
				*spirta = 1 ;
			}
			else
			{
				*kapnos = 1 ;
				*xarti = 1;
			}
			
			if(*xarti == 1 && *spirta == 1)
			{
				sem_post(SmokerSem[0]) ;
			}
			else if(*kapnos == 1 && *spirta == 1 )
			{
				sem_post(SmokerSem[1]) ;
			}
			else
			{
				sem_post(SmokerSem[2]) ;
			}
		}
	}
	//Smoker 1 
	else if(pid[0] != 0 && pid[1] == 0)
	{
		while(true)
		{
			sem_wait(SmokerSem[2]) ;
			sleep(2) ;
			printf("Smoker 1 pairnei \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			*kapnos = 0 ;
			*xarti = 0 ;
			*spirta = 0 ;
			printf("Smoker 1 pire \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			sem_post(SellerSem) ;
		}
	}
	//Smoker 2 
	else if(pid[0] != 0 && pid[1] != 0 && pid[2] == 0)
	{
		while(true)
		{
			sem_wait(SmokerSem[1]) ;
			sleep(2) ;
			printf("Smoker 2 pairnei \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			*kapnos = 0 ;
			*xarti = 0 ;
			*spirta = 0 ;
			printf("Smoker 2 pire \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			sem_post(SellerSem) ;
		}
	}
	//Smoker 3  
	else if(pid[0] != 0 && pid[1] != 0 && pid[2] != 0 && pid[3] == 0)
	{
		while(true)
		{
			sem_wait(SmokerSem[0]) ;
			sleep(2) ;
			printf("Smoker 3 pairnei \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			*kapnos = 0 ;
			*xarti = 0 ;
			*spirta = 0 ;
			printf("Smoker 3 pire \n") ;
			printf("Kapnos : %d\tSpirta : %d\tXarti : %d\n",*kapnos,*spirta,*xarti) ;
			sem_post(SellerSem) ;
		}
	}
	else
	{
		for(i = 0 ; i < 4 ; i++)
		{
			sem_unlink ("Sem0");   
        	sem_close(SmokerSem[0]);  
        	sem_unlink ("Sem1");   
        	sem_close(SmokerSem[1]);
        	sem_unlink ("Sem2");   
        	sem_close(SmokerSem[2]);  
        	sem_unlink ("Sem3");   
        	sem_close(SellerSem);
        	
		}
	}
	
	exit(0) ;
}
